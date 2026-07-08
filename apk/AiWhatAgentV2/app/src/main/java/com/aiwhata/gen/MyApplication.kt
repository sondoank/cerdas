package com.aiwhata.gen

import android.app.Application
import android.content.Intent
import android.util.Log

class MyApplication : Application() {
    override fun onCreate() {
        super.onCreate()
        
        Thread.setDefaultUncaughtExceptionHandler { thread, exception ->
            Log.e("AiWhatCrash", "Uncaught exception", exception)
            
            val intent = Intent(applicationContext, CrashActivity::class.java).apply {
                putExtra("error", Log.getStackTraceString(exception))
                addFlags(Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK)
            }
            
            applicationContext.startActivity(intent)
            
            // Kill the current process so the OS doesn't show the default crash dialog
            android.os.Process.killProcess(android.os.Process.myPid())
            System.exit(1)
        }
    }
}
