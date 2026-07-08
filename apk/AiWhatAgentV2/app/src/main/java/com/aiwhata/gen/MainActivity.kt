package com.aiwhata.gen

import android.content.Context
import android.content.Intent
import android.os.Bundle
import android.provider.Settings
import android.widget.Toast
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.compose.foundation.Image
import androidx.compose.foundation.background
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.verticalScroll
import androidx.compose.foundation.clickable
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.text.input.VisualTransformation
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.aiwhata.gen.api.LoginRequest
import com.aiwhata.gen.api.LoginResponse
import com.aiwhata.gen.api.RetrofitClient
import com.aiwhata.gen.service.TaskService
import com.aiwhata.gen.ui.theme.AiWhatAgenTheme
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response
import android.content.BroadcastReceiver
import android.content.IntentFilter

class MainActivity : ComponentActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        
        setContent {
            AiWhatAgenTheme {
                val prefs = getSharedPreferences("agent_prefs", Context.MODE_PRIVATE)
                var isLoggedIn by remember { mutableStateOf(prefs.getString("token", null) != null) }

                if (isLoggedIn) {
                    DashboardScreen(
                        prefs = prefs,
                        onLogout = {
                            prefs.edit().remove("token").apply()
                            stopService(Intent(this, TaskService::class.java))
                            isLoggedIn = false
                        },
                        onEnableAccessibility = {
                            startActivity(Intent(Settings.ACTION_ACCESSIBILITY_SETTINGS))
                        }
                    )
                } else {
                    LoginScreen(onLoginSuccess = { token ->
                        prefs.edit().putString("token", token).apply()
                        startForegroundService(Intent(this, TaskService::class.java))
                        isLoggedIn = true
                    })
                }
            }
        }
        
        // Auto start service if already logged in
        val prefs = getSharedPreferences("agent_prefs", Context.MODE_PRIVATE)
        if (prefs.getString("token", null) != null) {
            startForegroundService(Intent(this, TaskService::class.java))
        }
    }

    @OptIn(ExperimentalMaterial3Api::class)
    @Composable
    fun LoginScreen(onLoginSuccess: (String) -> Unit) {
        var email by remember { mutableStateOf("") }
        var password by remember { mutableStateOf("") }
        var deviceName by remember { mutableStateOf(android.os.Build.MODEL) }
        var isLoading by remember { mutableStateOf(false) }
        var passwordVisible by remember { mutableStateOf(false) }

        Box(
            modifier = Modifier
                .fillMaxSize()
                .background(
                    brush = androidx.compose.ui.graphics.Brush.verticalGradient(
                        colors = listOf(
                            Color(0xFF0A2342),
                            Color(0xFF1A4A6E),
                            Color(0xFF0D7A4E)
                        )
                    )
                ),
            contentAlignment = Alignment.Center
        ) {
            Column(
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(horizontal = 28.dp),
                horizontalAlignment = Alignment.CenterHorizontally
            ) {
                // Logo
                androidx.compose.foundation.Image(
                    painter = androidx.compose.ui.res.painterResource(id = R.drawable.logo_aiwhat),
                    contentDescription = "AiWhat Logo",
                    modifier = Modifier
                        .width(220.dp)
                        .height(90.dp)
                        .padding(bottom = 8.dp)
                )

                Spacer(modifier = Modifier.height(4.dp))

                // Subtitle
                Text(
                    text = "Mobile Agent",
                    fontSize = 16.sp,
                    color = Color(0xFF8ECFB0),
                    fontWeight = FontWeight.Medium,
                    letterSpacing = 3.sp
                )

                Spacer(modifier = Modifier.height(32.dp))

                // Login Card
                androidx.compose.material3.Surface(
                    modifier = Modifier.fillMaxWidth(),
                    shape = androidx.compose.foundation.shape.RoundedCornerShape(24.dp),
                    color = Color(0x1AFFFFFF),
                    tonalElevation = 0.dp
                ) {
                    Column(
                        modifier = Modifier.padding(24.dp),
                        verticalArrangement = Arrangement.spacedBy(16.dp)
                    ) {
                        Text(
                            text = "Masuk ke Akun Anda",
                            fontSize = 18.sp,
                            fontWeight = FontWeight.Bold,
                            color = Color.White
                        )

                        // Email Field
                        OutlinedTextField(
                            value = email,
                            onValueChange = { email = it },
                            label = { Text("Email", color = Color(0xFFAACCBB)) },
                            leadingIcon = {
                                Text("✉", fontSize = 18.sp, modifier = Modifier.padding(start = 4.dp))
                            },
                            modifier = Modifier.fillMaxWidth(),
                            shape = androidx.compose.foundation.shape.RoundedCornerShape(12.dp),
                            colors = OutlinedTextFieldDefaults.colors(
                                focusedBorderColor = Color(0xFF00D68F),
                                unfocusedBorderColor = Color(0x55FFFFFF),
                                focusedTextColor = Color.White,
                                unfocusedTextColor = Color.White,
                                cursorColor = Color(0xFF00D68F)
                            ),
                            singleLine = true
                        )

                        // Password Field
                        OutlinedTextField(
                            value = password,
                            onValueChange = { password = it },
                            label = { Text("Password", color = Color(0xFFAACCBB)) },
                            leadingIcon = {
                                Text("🔒", fontSize = 18.sp, modifier = Modifier.padding(start = 4.dp))
                            },
                            trailingIcon = {
                                TextButton(onClick = { passwordVisible = !passwordVisible }) {
                                    Text(
                                        if (passwordVisible) "Hide" else "Show",
                                        color = Color(0xFF00D68F),
                                        fontSize = 12.sp
                                    )
                                }
                            },
                            visualTransformation = if (passwordVisible)
                                androidx.compose.ui.text.input.VisualTransformation.None
                            else
                                androidx.compose.ui.text.input.PasswordVisualTransformation(),
                            modifier = Modifier.fillMaxWidth(),
                            shape = androidx.compose.foundation.shape.RoundedCornerShape(12.dp),
                            colors = OutlinedTextFieldDefaults.colors(
                                focusedBorderColor = Color(0xFF00D68F),
                                unfocusedBorderColor = Color(0x55FFFFFF),
                                focusedTextColor = Color.White,
                                unfocusedTextColor = Color.White,
                                cursorColor = Color(0xFF00D68F)
                            ),
                            singleLine = true
                        )

                        // Device Name Field
                        OutlinedTextField(
                            value = deviceName,
                            onValueChange = { deviceName = it },
                            label = { Text("Nama Perangkat", color = Color(0xFFAACCBB)) },
                            leadingIcon = {
                                Text("📱", fontSize = 18.sp, modifier = Modifier.padding(start = 4.dp))
                            },
                            modifier = Modifier.fillMaxWidth(),
                            shape = androidx.compose.foundation.shape.RoundedCornerShape(12.dp),
                            colors = OutlinedTextFieldDefaults.colors(
                                focusedBorderColor = Color(0xFF00D68F),
                                unfocusedBorderColor = Color(0x55FFFFFF),
                                focusedTextColor = Color.White,
                                unfocusedTextColor = Color.White,
                                cursorColor = Color(0xFF00D68F)
                            ),
                            singleLine = true
                        )

                        Spacer(modifier = Modifier.height(4.dp))

                        // Login Button
                        Button(
                            onClick = {
                                isLoading = true
                                val request = com.aiwhata.gen.api.LoginRequest(email, password, deviceName)
                                RetrofitClient.instance.login(request).enqueue(object : retrofit2.Callback<com.aiwhata.gen.api.LoginResponse> {
                                    override fun onResponse(call: retrofit2.Call<com.aiwhata.gen.api.LoginResponse>, response: retrofit2.Response<com.aiwhata.gen.api.LoginResponse>) {
                                        isLoading = false
                                        if (response.isSuccessful && response.body()?.agent_token != null) {
                                            onLoginSuccess(response.body()!!.agent_token!!)
                                        } else {
                                            Toast.makeText(this@MainActivity, "Login Gagal! Periksa email & password.", Toast.LENGTH_LONG).show()
                                        }
                                    }
                                    override fun onFailure(call: retrofit2.Call<com.aiwhata.gen.api.LoginResponse>, t: Throwable) {
                                        isLoading = false
                                        Toast.makeText(this@MainActivity, "Gagal terhubung ke server!", Toast.LENGTH_LONG).show()
                                    }
                                })
                            },
                            modifier = Modifier
                                .fillMaxWidth()
                                .height(52.dp),
                            enabled = !isLoading,
                            shape = androidx.compose.foundation.shape.RoundedCornerShape(12.dp),
                            colors = ButtonDefaults.buttonColors(
                                containerColor = Color(0xFF00D68F),
                                disabledContainerColor = Color(0xFF005A3A)
                            )
                        ) {
                            if (isLoading) {
                                CircularProgressIndicator(
                                    color = Color.White,
                                    modifier = Modifier.size(24.dp),
                                    strokeWidth = 2.dp
                                )
                            } else {
                                Text(
                                    "Login & Mulai Agen",
                                    fontSize = 16.sp,
                                    fontWeight = FontWeight.Bold,
                                    color = Color(0xFF0A2342)
                                )
                            }
                        }
                    }
                }

                Spacer(modifier = Modifier.height(24.dp))

                Text(
                    text = "© 2025 AiWhat Growth Ecosystem",
                    fontSize = 12.sp,
                    color = Color(0x88FFFFFF)
                )
            }
        }
    }


    @OptIn(ExperimentalMaterial3Api::class)
    @Composable
    fun DashboardScreen(prefs: android.content.SharedPreferences, onLogout: () -> Unit, onEnableAccessibility: () -> Unit) {
        val context = androidx.compose.ui.platform.LocalContext.current
        val activity = context as? android.app.Activity
        val powerManager = context.getSystemService(Context.POWER_SERVICE) as android.os.PowerManager
        
        // Read states
        var sentCount by remember { mutableStateOf(prefs.getInt("sent_count", 0)) }
        var minDelay by remember { mutableStateOf(prefs.getInt("polling_delay_min", 30).toFloat()) }
        var maxDelay by remember { mutableStateOf(prefs.getInt("polling_delay_max", 60).toFloat()) }
        var isPaused by remember { mutableStateOf(prefs.getBoolean("is_paused", false)) }
        var remainingSeconds by remember { mutableStateOf(0) }
        var waTarget by remember { mutableStateOf(prefs.getString("wa_target", "com.whatsapp") ?: "com.whatsapp") }
        var isNightMode by remember { mutableStateOf(false) }
        var showHelpDialog by remember { mutableStateOf(false) }
        var showLogoutDialog by remember { mutableStateOf(false) }
        var isIgnoringBattery by remember { mutableStateOf(powerManager.isIgnoringBatteryOptimizations(context.packageName)) }

        // Refresh battery state on resume
        val lifecycleOwner = androidx.compose.ui.platform.LocalLifecycleOwner.current
        DisposableEffect(lifecycleOwner) {
            val observer = androidx.lifecycle.LifecycleEventObserver { _, event ->
                if (event == androidx.lifecycle.Lifecycle.Event.ON_RESUME) {
                    isIgnoringBattery = powerManager.isIgnoringBatteryOptimizations(context.packageName)
                }
            }
            lifecycleOwner.lifecycle.addObserver(observer)
            onDispose {
                lifecycleOwner.lifecycle.removeObserver(observer)
            }
        }

        // Night Mode Effect
        LaunchedEffect(isNightMode) {
            activity?.window?.let { window ->
                if (isNightMode) {
                    window.addFlags(android.view.WindowManager.LayoutParams.FLAG_KEEP_SCREEN_ON)
                    val params = window.attributes
                    params.screenBrightness = 0.01f
                    window.attributes = params
                } else {
                    window.clearFlags(android.view.WindowManager.LayoutParams.FLAG_KEEP_SCREEN_ON)
                    val params = window.attributes
                    params.screenBrightness = android.view.WindowManager.LayoutParams.BRIGHTNESS_OVERRIDE_NONE
                    window.attributes = params
                }
            }
        }

        // Listen to Broadcasts from TaskService
        DisposableEffect(Unit) {
            val receiver = object : BroadcastReceiver() {
                override fun onReceive(context: Context?, intent: Intent?) {
                    remainingSeconds = intent?.getIntExtra("remaining", 0) ?: 0
                }
            }
            registerReceiver(receiver, IntentFilter("com.aiwhata.gen.TICK"), Context.RECEIVER_EXPORTED)
            onDispose { unregisterReceiver(receiver) }
        }

        Scaffold(
            topBar = {
                TopAppBar(
                    title = { Text("AiWhat Agent Pro V1.2", fontWeight = FontWeight.Bold, color = Color.White) },
                    colors = TopAppBarDefaults.topAppBarColors(containerColor = Color.Transparent),
                    actions = {
                        TextButton(onClick = { showHelpDialog = true }) {
                            Text("Panduan", color = Color(0xFF00D68F))
                        }
                        TextButton(onClick = { showLogoutDialog = true }) {
                            Text("Logout", color = Color(0xFFFF5252))
                        }
                    }
                )
            },
            containerColor = Color.Transparent
        ) { padding ->
            if (showHelpDialog) {
                AlertDialog(
                    onDismissRequest = { showHelpDialog = false },
                    title = { Text("Panduan Penggunaan") },
                    text = {
                        Column(modifier = Modifier.verticalScroll(rememberScrollState())) {
                            Text("1. Persiapan Awal:", fontWeight = FontWeight.Bold, color = Color.White)
                            Text("• Tekan tombol 'Izinkan Aksesibilitas WA' di bagian bawah layar utama. Cari layanan 'AiWhat Agent Pro' di pengaturan HP Anda dan nyalakan. Ini hanya perlu dilakukan 1 kali. Aksesibilitas ini berguna agar agen bisa menekan tombol kirim di WA Anda secara otomatis.")
                            Text("• Pastikan status 'Optimasi Baterai' berwarna hijau dengan keterangan 'Aman'. Jika masih merah atau bertuliskan 'Wajib dikecualikan', tekan tombol 'Izinkan' agar Android tidak mematikan agen ini secara otomatis saat layar mati.")
                            Spacer(modifier = Modifier.height(12.dp))
                            
                            Text("2. Target & Jeda (Sangat Penting):", fontWeight = FontWeight.Bold, color = Color.White)
                            Text("• Target: Pilih 'WA Regular' atau 'WA Business' sesuai dengan aplikasi WhatsApp yang Anda gunakan untuk mengirim pesan.")
                            Text("• Delay (Jeda): Atur Minimal Delay dan Maksimal Delay. Kami sangat menyarankan jeda di antara 30 hingga 60 detik. Hindari jeda di bawah 10 detik karena dapat menyebabkan nomor Anda diblokir (banned) oleh pihak WhatsApp karena terdeteksi sebagai spam.")
                            Spacer(modifier = Modifier.height(12.dp))
                            
                            Text("3. Proses Pengiriman Ribuan Pesan:", fontWeight = FontWeight.Bold, color = Color.White)
                            Text("• Setelah agen berjalan, Anda bisa menekan tombol HOME pada HP. Agen akan tetap bekerja di latar belakang (background) mengambil antrean dan mengeksekusinya.")
                            Text("• Jika Anda ingin meninggalkan HP, hidupkan fitur 'Night Mode'. Layar HP akan menjadi sangat gelap (menghemat baterai secara drastis) namun agen akan tetap siaga penuh.")
                            Spacer(modifier = Modifier.height(12.dp))
                            
                            Text("4. Arti Tampilan Layar:", fontWeight = FontWeight.Bold, color = Color.White)
                            Text("• Pesan Terkirim: Menampilkan total jumlah pesan yang telah berhasil dieksekusi dan terkirim dari HP ini.")
                            Text("• Cek Tugas: Menghitung mundur (countdown) sebelum agen mengecek server kembali untuk melihat apakah ada tugas/pesan baru yang harus dikirim.")
                            Text("• Pause Agent: Gunakan fitur ini jika Anda ingin menghentikan pengiriman sementara waktu tanpa harus Logout.")
                        }
                    },
                    confirmButton = {
                        TextButton(onClick = { showHelpDialog = false }) {
                            Text("Paham & Tutup", color = Color(0xFF00D68F))
                        }
                    },
                    containerColor = Color(0xFF1E2B38),
                    titleContentColor = Color.White,
                    textContentColor = Color(0xFFAACCBB)
                )
            }

            if (showLogoutDialog) {
                AlertDialog(
                    onDismissRequest = { showLogoutDialog = false },
                    title = { Text("Konfirmasi Logout") },
                    text = { Text("Apakah Anda yakin ingin keluar? Proses agen di latar belakang akan dihentikan.") },
                    confirmButton = {
                        TextButton(onClick = { 
                            showLogoutDialog = false
                            onLogout()
                        }) {
                            Text("Ya, Keluar", color = Color(0xFFFF5252))
                        }
                    },
                    dismissButton = {
                        TextButton(onClick = { showLogoutDialog = false }) {
                            Text("Batal", color = Color(0xFFAACCBB))
                        }
                    },
                    containerColor = Color(0xFF1E2B38),
                    titleContentColor = Color.White,
                    textContentColor = Color(0xFFAACCBB)
                )
            }

            Box(
                modifier = Modifier
                    .fillMaxSize()
                    .background(
                        brush = androidx.compose.ui.graphics.Brush.verticalGradient(
                            colors = listOf(
                                Color(0xFF0A2342),
                                Color(0xFF1A4A6E),
                                Color(0xFF0D7A4E)
                            )
                        )
                    )
            ) {
                Column(
                    modifier = Modifier
                        .fillMaxSize()
                        .padding(padding)
                        .padding(horizontal = 20.dp, vertical = 16.dp)
                        .verticalScroll(rememberScrollState()),
                    verticalArrangement = Arrangement.spacedBy(16.dp)
                ) {
                    // Header Stats Row
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.spacedBy(16.dp)
                    ) {
                        // Sent Counter Card
                        androidx.compose.material3.Surface(
                            modifier = Modifier.weight(1f).wrapContentHeight(),
                            shape = RoundedCornerShape(20.dp),
                            color = Color(0x1AFFFFFF),
                            tonalElevation = 0.dp
                        ) {
                            Column(
                                modifier = Modifier.padding(vertical = 20.dp, horizontal = 12.dp),
                                horizontalAlignment = Alignment.CenterHorizontally,
                                verticalArrangement = Arrangement.Center
                            ) {
                                Text("Pesan Terkirim", fontSize = 14.sp, color = Color(0xFFAACCBB))
                                Spacer(modifier = Modifier.height(4.dp))
                                Text("$sentCount", fontSize = 36.sp, fontWeight = FontWeight.Bold, color = Color(0xFF00D68F))
                                Spacer(modifier = Modifier.height(8.dp))
                                Box(
                                    modifier = Modifier
                                        .clickable { sentCount = prefs.getInt("sent_count", 0) }
                                        .padding(4.dp)
                                ) {
                                    Text("Refresh", fontSize = 12.sp, color = Color.White)
                                }
                            }
                        }

                        // Next Task Card
                        androidx.compose.material3.Surface(
                            modifier = Modifier.weight(1f).wrapContentHeight(),
                            shape = RoundedCornerShape(20.dp),
                            color = Color(0x1AFFFFFF),
                            tonalElevation = 0.dp
                        ) {
                            Column(
                                modifier = Modifier.padding(vertical = 20.dp, horizontal = 12.dp),
                                horizontalAlignment = Alignment.CenterHorizontally,
                                verticalArrangement = Arrangement.Center
                            ) {
                                Text("Cek Tugas", fontSize = 14.sp, color = Color(0xFFAACCBB))
                                Spacer(modifier = Modifier.height(4.dp))
                                Text(
                                    "${remainingSeconds}s", 
                                    fontSize = 36.sp, 
                                    fontWeight = FontWeight.Bold, 
                                    color = if (isPaused) Color(0xFFFFA500) else if (remainingSeconds > 0) Color(0xFF00D68F) else Color.White
                                )
                                Spacer(modifier = Modifier.height(8.dp))
                                Box(modifier = Modifier.padding(4.dp)) {
                                    Text(if (isPaused) "PAUSED" else if (remainingSeconds > 0) "Menunggu..." else "Memeriksa...", fontSize = 12.sp, color = Color(0x88FFFFFF))
                                }
                            }
                        }
                    }

                    // Main Settings Group
                    androidx.compose.material3.Surface(
                        modifier = Modifier.fillMaxWidth(),
                        shape = RoundedCornerShape(24.dp),
                        color = Color(0x1AFFFFFF),
                        tonalElevation = 0.dp
                    ) {
                        Column(
                            modifier = Modifier.padding(20.dp),
                            verticalArrangement = Arrangement.spacedBy(16.dp)
                        ) {
                            Text(
                                "Pengaturan Agen",
                                fontSize = 18.sp,
                                fontWeight = FontWeight.Bold,
                                color = Color.White
                            )
                            Divider(color = Color(0x33FFFFFF), thickness = 1.dp)

                            // Pause Toggle
                            Row(verticalAlignment = Alignment.CenterVertically, modifier = Modifier.fillMaxWidth()) {
                                Column(modifier = Modifier.weight(1f)) {
                                    Text("Pause Agent", color = Color.White, fontSize = 16.sp, fontWeight = FontWeight.Medium)
                                    Text("Hentikan pengiriman sementara", color = Color(0xFFAACCBB), fontSize = 12.sp)
                                }
                                Switch(
                                    checked = isPaused, 
                                    onCheckedChange = { 
                                        isPaused = it 
                                        prefs.edit().putBoolean("is_paused", it).apply()
                                    },
                                    colors = SwitchDefaults.colors(checkedThumbColor = Color(0xFF00D68F), checkedTrackColor = Color(0x4400D68F))
                                )
                            }
                            
                            Divider(color = Color(0x11FFFFFF), thickness = 1.dp)

                            // Night Mode Toggle
                            Row(verticalAlignment = Alignment.CenterVertically, modifier = Modifier.fillMaxWidth()) {
                                Column(modifier = Modifier.weight(1f)) {
                                    Text("Night Mode", color = Color.White, fontSize = 16.sp, fontWeight = FontWeight.Medium)
                                    Text("Redupkan layar (Hemat Baterai)", color = Color(0xFFAACCBB), fontSize = 12.sp)
                                }
                                Switch(
                                    checked = isNightMode, 
                                    onCheckedChange = { isNightMode = it },
                                    colors = SwitchDefaults.colors(checkedThumbColor = Color(0xFF00D68F), checkedTrackColor = Color(0x4400D68F))
                                )
                            }

                            Divider(color = Color(0x11FFFFFF), thickness = 1.dp)

                            // Battery Optimization Status
                            Row(verticalAlignment = Alignment.CenterVertically, modifier = Modifier.fillMaxWidth()) {
                                Column(modifier = Modifier.weight(1f)) {
                                    Text("Optimasi Baterai", color = Color.White, fontSize = 16.sp, fontWeight = FontWeight.Medium)
                                    if (isIgnoringBattery) {
                                        Text("Dikecualikan (Aman dari sistem)", color = Color(0xFF00D68F), fontSize = 12.sp)
                                    } else {
                                        Text("Wajib dikecualikan agar stabil!", color = Color(0xFFFF5252), fontSize = 12.sp)
                                    }
                                }
                                if (isIgnoringBattery) {
                                    Text("✓ Aman", color = Color(0xFF00D68F), fontWeight = FontWeight.Bold)
                                } else {
                                    Button(
                                        onClick = {
                                            try {
                                                val intent = Intent(Settings.ACTION_REQUEST_IGNORE_BATTERY_OPTIMIZATIONS)
                                                intent.data = android.net.Uri.parse("package:${context.packageName}")
                                                context.startActivity(intent)
                                            } catch (e: Exception) {
                                                context.startActivity(Intent(Settings.ACTION_IGNORE_BATTERY_OPTIMIZATION_SETTINGS))
                                            }
                                        },
                                        colors = ButtonDefaults.buttonColors(containerColor = Color(0xFFFF5252)),
                                        contentPadding = PaddingValues(horizontal = 12.dp, vertical = 4.dp),
                                        modifier = Modifier.height(36.dp)
                                    ) {
                                        Text("Izinkan", color = Color.White, fontSize = 12.sp)
                                    }
                                }
                            }

                            Divider(color = Color(0x11FFFFFF), thickness = 1.dp)

                            // Target App Selection
                            Column(modifier = Modifier.fillMaxWidth()) {
                                Text("Target Aplikasi", color = Color.White, fontSize = 16.sp, fontWeight = FontWeight.Medium)
                                Spacer(modifier = Modifier.height(8.dp))
                                Row(verticalAlignment = Alignment.CenterVertically) {
                                    RadioButton(
                                        selected = waTarget == "com.whatsapp",
                                        onClick = { waTarget = "com.whatsapp"; prefs.edit().putString("wa_target", "com.whatsapp").apply() },
                                        colors = RadioButtonDefaults.colors(selectedColor = Color(0xFF00D68F), unselectedColor = Color(0xFFAACCBB))
                                    )
                                    Text("WA Regular", color = Color.White, fontSize = 14.sp)
                                    Spacer(modifier = Modifier.width(16.dp))
                                    RadioButton(
                                        selected = waTarget == "com.whatsapp.w4b",
                                        onClick = { waTarget = "com.whatsapp.w4b"; prefs.edit().putString("wa_target", "com.whatsapp.w4b").apply() },
                                        colors = RadioButtonDefaults.colors(selectedColor = Color(0xFF00D68F), unselectedColor = Color(0xFFAACCBB))
                                    )
                                    Text("WA Business", color = Color.White, fontSize = 14.sp)
                                }
                            }

                            Divider(color = Color(0x11FFFFFF), thickness = 1.dp)

                            // Delays
                            Column(modifier = Modifier.fillMaxWidth()) {
                                Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                                    Text("Minimal Delay", color = Color.White, fontSize = 14.sp, fontWeight = FontWeight.Medium)
                                    Text("${minDelay.toInt()}s", color = Color(0xFF00D68F), fontSize = 14.sp, fontWeight = FontWeight.Bold)
                                }
                                Slider(
                                    value = minDelay,
                                    onValueChange = { 
                                        minDelay = it 
                                        if (minDelay > maxDelay) maxDelay = minDelay
                                        prefs.edit().putInt("polling_delay_min", minDelay.toInt()).apply()
                                        prefs.edit().putInt("polling_delay_max", maxDelay.toInt()).apply()
                                    },
                                    valueRange = 5f..120f,
                                    colors = SliderDefaults.colors(thumbColor = Color(0xFF00D68F), activeTrackColor = Color(0xFF00D68F), inactiveTrackColor = Color(0x44FFFFFF))
                                )

                                Spacer(modifier = Modifier.height(8.dp))

                                Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                                    Text("Maksimal Delay", color = Color.White, fontSize = 14.sp, fontWeight = FontWeight.Medium)
                                    Text("${maxDelay.toInt()}s", color = Color(0xFF00D68F), fontSize = 14.sp, fontWeight = FontWeight.Bold)
                                }
                                Slider(
                                    value = maxDelay,
                                    onValueChange = { 
                                        maxDelay = it 
                                        if (maxDelay < minDelay) minDelay = maxDelay
                                        prefs.edit().putInt("polling_delay_max", maxDelay.toInt()).apply()
                                        prefs.edit().putInt("polling_delay_min", minDelay.toInt()).apply()
                                    },
                                    valueRange = 5f..300f,
                                    colors = SliderDefaults.colors(thumbColor = Color(0xFF00D68F), activeTrackColor = Color(0xFF00D68F), inactiveTrackColor = Color(0x44FFFFFF))
                                )
                            }
                        }
                    }

                    Spacer(modifier = Modifier.height(8.dp))

                    // Accessibility Button
                    Button(
                        onClick = onEnableAccessibility,
                        modifier = Modifier
                            .fillMaxWidth()
                            .height(56.dp),
                        shape = RoundedCornerShape(16.dp),
                        colors = ButtonDefaults.buttonColors(containerColor = Color(0xFF00D68F))
                    ) {
                        Text("Izinkan Aksesibilitas WA", fontSize = 16.sp, fontWeight = FontWeight.Bold, color = Color(0xFF0A2342))
                    }
                    
                    Spacer(modifier = Modifier.height(48.dp)) // Added extra bottom space to prevent cutoff
                }
            }
        }
    }
}