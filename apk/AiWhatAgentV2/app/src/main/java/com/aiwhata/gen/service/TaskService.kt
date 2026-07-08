package com.aiwhata.gen.service

import android.app.*
import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import android.content.IntentFilter
import android.net.Uri
import android.os.Build
import android.os.IBinder
import android.util.Log
import androidx.core.app.NotificationCompat
import com.aiwhata.gen.api.RetrofitClient
import com.aiwhata.gen.api.TaskResponse
import kotlinx.coroutines.*
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response
import java.io.File
import java.net.URL
import androidx.core.content.FileProvider

class TaskService : Service() {

    private var job: Job? = null
    private val scope = CoroutineScope(Dispatchers.IO)
    private var currentTaskId: String? = null
    
    companion object {
        const val CHANNEL_ID = "TaskServiceChannel"
        const val NOTIFICATION_ID = 1
    }

    private val taskCompletedReceiver = object : BroadcastReceiver() {
        override fun onReceive(context: Context?, intent: Intent?) {
            val status = intent?.getStringExtra("status") ?: "success"
            val taskId = currentTaskId ?: return
            
            val prefs = getSharedPreferences("agent_prefs", Context.MODE_PRIVATE)
            val token = prefs.getString("token", null) ?: return
            
            val request = com.aiwhata.gen.api.ReportRequest(task_id = taskId, status = if(status == "success") "2" else "3")
            RetrofitClient.instance.reportTask("Bearer $token", request).enqueue(object : Callback<com.aiwhata.gen.api.ReportResponse> {
                override fun onResponse(call: Call<com.aiwhata.gen.api.ReportResponse>, response: Response<com.aiwhata.gen.api.ReportResponse>) {
                    Log.d("WA_AGENT", "Task reported: $taskId")
                }
                override fun onFailure(call: Call<com.aiwhata.gen.api.ReportResponse>, t: Throwable) {
                    Log.e("WA_AGENT", "Task report failed: ${t.message}")
                }
            })
            currentTaskId = null
            WhatsAppAccessibilityService.isTaskRunning = false
        }
    }

    override fun onCreate() {
        super.onCreate()
        createNotificationChannel()
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
            registerReceiver(taskCompletedReceiver, IntentFilter("com.aiwhata.gen.TASK_COMPLETED"), Context.RECEIVER_EXPORTED)
        } else {
            @Suppress("UnspecifiedRegisterReceiverFlag")
            registerReceiver(taskCompletedReceiver, IntentFilter("com.aiwhata.gen.TASK_COMPLETED"))
        }
    }

    override fun onStartCommand(intent: Intent?, flags: Int, startId: Int): Int {
        val notificationIntent = Intent(this, com.aiwhata.gen.MainActivity::class.java)
        val pendingIntent = PendingIntent.getActivity(
            this,
            0,
            notificationIntent,
            PendingIntent.FLAG_IMMUTABLE or PendingIntent.FLAG_UPDATE_CURRENT
        )

        val notification = NotificationCompat.Builder(this, CHANNEL_ID)
            .setContentTitle("AiWhat Agent V2")
            .setContentText("Agent is running in the background")
            .setSmallIcon(android.R.drawable.ic_menu_send)
            .setContentIntent(pendingIntent)
            .build()
            
        if (Build.VERSION.SDK_INT >= 34) {
            startForeground(NOTIFICATION_ID, notification, android.content.pm.ServiceInfo.FOREGROUND_SERVICE_TYPE_DATA_SYNC)
        } else {
            startForeground(NOTIFICATION_ID, notification)
        }

        // Start Polling Loop
        job?.cancel()
        job = scope.launch {
            while (isActive) {
                // Get delay from SharedPreferences
                val prefs = getSharedPreferences("agent_prefs", Context.MODE_PRIVATE)
                val minDelay = prefs.getInt("polling_delay_min", 30)
                val maxDelay = prefs.getInt("polling_delay_max", 60)
                val delaySeconds = if (minDelay >= maxDelay) minDelay else kotlin.random.Random.nextInt(minDelay, maxDelay + 1)
                
                for (i in delaySeconds downTo 1) {
                    if (!isActive) break
                    sendBroadcast(Intent("com.aiwhata.gen.TICK").apply {
                        putExtra("remaining", i)
                    })
                    delay(1000L)
                }
                
                if (isActive) {
                    sendBroadcast(Intent("com.aiwhata.gen.TICK").apply {
                        putExtra("remaining", 0)
                    })
                    pollTasks()
                }
            }
        }

        return START_STICKY
    }

    private fun pollTasks() {
        val prefs = getSharedPreferences("agent_prefs", Context.MODE_PRIVATE)
        val token = prefs.getString("token", null) ?: return
        val isPaused = prefs.getBoolean("is_paused", false)
        
        if (isPaused) {
            Log.d("WA_AGENT", "Agent is paused. Skipping poll.")
            return
        }

        RetrofitClient.instance.getTasks("Bearer $token").enqueue(object : Callback<TaskResponse> {
            override fun onResponse(call: Call<TaskResponse>, response: Response<TaskResponse>) {
                if (response.isSuccessful && response.body() != null) {
                    val tasks = response.body()?.tasks
                    if (!tasks.isNullOrEmpty()) {
                        val firstTask = tasks[0]
                        currentTaskId = firstTask.id
                        val waTarget = prefs.getString("wa_target", "com.whatsapp") ?: "com.whatsapp"
                        
                        scope.launch {
                            val messageText = firstTask.message ?: ""
                            WhatsAppAccessibilityService.isTaskRunning = true
                            sendWhatsAppMessage(firstTask.phone, messageText, firstTask.media_url, waTarget)
                            
                            // Increment Sent Counter in SharedPreferences for UI to read
                            val currentSent = prefs.getInt("sent_count", 0)
                            prefs.edit().putInt("sent_count", currentSent + 1).apply()
                            
                            // Failsafe: Reset flag after 20s if somehow it wasn't reset by the broadcast
                            delay(20000)
                            WhatsAppAccessibilityService.isTaskRunning = false
                        }
                    }
                }
            }

            override fun onFailure(call: Call<TaskResponse>, t: Throwable) {
                Log.e("WA_AGENT", "Polling failed: ${t.message}")
            }
        })
    }

    private suspend fun sendWhatsAppMessage(phone: String, message: String, mediaUrl: String?, targetPackage: String) {
        var imageUri: Uri? = null
        
        // Download image if mediaUrl is provided
        if (!mediaUrl.isNullOrEmpty()) {
            try {
                val file = File(cacheDir, "shared_image.jpg")
                withContext(Dispatchers.IO) {
                    val bytes = URL(mediaUrl).readBytes()
                    file.writeBytes(bytes)
                }
                imageUri = FileProvider.getUriForFile(this, "$packageName.fileprovider", file)
            } catch (e: Exception) {
                Log.e("WA_AGENT", "Failed to download media: ${e.message}")
            }
        }

        if (imageUri != null) {
            val intent = Intent(Intent.ACTION_SEND).apply {
                type = "image/*"
                setPackage(targetPackage)
                putExtra(Intent.EXTRA_STREAM, imageUri)
                putExtra(Intent.EXTRA_TEXT, message)
                putExtra("jid", "$phone@s.whatsapp.net")
                addFlags(Intent.FLAG_ACTIVITY_NEW_TASK)
                addFlags(Intent.FLAG_GRANT_READ_URI_PERMISSION)
            }
            try {
                startActivity(intent)
                Log.d("WA_AGENT", "WhatsApp Image Intent Started")
            } catch (e: Exception) {
                Log.e("WA_AGENT", "WhatsApp not installed or error: ${e.message}")
            }
        } else {
            val url = "https://api.whatsapp.com/send?phone=$phone&text=${Uri.encode(message)}"
            val intent = Intent(Intent.ACTION_VIEW, Uri.parse(url)).apply {
                setPackage(targetPackage)
                addFlags(Intent.FLAG_ACTIVITY_NEW_TASK)
            }
            
            try {
                startActivity(intent)
                Log.d("WA_AGENT", "WhatsApp Text Intent Started")
            } catch (e: Exception) {
                Log.e("WA_AGENT", "WhatsApp not installed or error: ${e.message}")
            }
        }
    }

    override fun onDestroy() {
        super.onDestroy()
        job?.cancel()
        unregisterReceiver(taskCompletedReceiver)
    }

    override fun onBind(intent: Intent?): IBinder? {
        return null
    }

    private fun createNotificationChannel() {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            val serviceChannel = NotificationChannel(
                CHANNEL_ID,
                "Agent Service Channel",
                NotificationManager.IMPORTANCE_LOW
            )
            val manager = getSystemService(NotificationManager::class.java)
            manager.createNotificationChannel(serviceChannel)
        }
    }
}
