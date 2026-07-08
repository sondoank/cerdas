# Dokumentasi Teknis Pengembangan APK Mobile Agent AIWhat

Dokumen ini ditujukan untuk Developer Android sebagai panduan membangun aplikasi "Mobile Agent" yang akan bertindak sebagai eksekutor pengiriman pesan WhatsApp via aplikasi resmi.

## 1. Arsitektur Aplikasi
Aplikasi ini harus berjalan di latar belakang (Background) dan menggunakan **Accessibility Service** untuk mengontrol UI WhatsApp.

- **Bahasa:** Kotlin / Java (Native)
- **Library Utama:** 
  - `Retrofit2` / `Volley` (HTTP Client)
  - `WorkManager` (Periodic Task)
  - `Foreground Service` (Agar tidak dimatikan sistem Android)

## 2. API Endpoints (Integrasi ke Server)
Base URL: `https://aiwhat.in/api/v1/agent/`

### A. Login & Authentication
**POST** `/login`
- Body: `{ "email": "...", "password": "...", "device_name": "..." }`
- Response: `{ "token": "...", "agent_id": "..." }`
*Simpan token di SharedPreferences / DataStore.*

### B. Pengambilan Tugas (Polling)
**GET** `/tasks`
- Header: `Authorization: Bearer <TOKEN>`
- Response: 
```json
{
  "tasks": [
    {
      "id": 123,
      "phone": "62812345678",
      "message": "Halo, ini pesan dari Mobile Agent!",
      "file": "https://..."
    }
  ]
}
```

### C. Laporan Status
**POST** `/report`
- Body: `{ "task_id": 123, "status": "sent" }` // atau "failed"

---

## 3. Core Logic: Accessibility Service
Ini adalah bagian terpenting. Gunakan `AccessibilityService` untuk mendeteksi UI WhatsApp.

### Snippet: Mengetik dan Mengirim Pesan
```kotlin
// Contoh Logika Dasar (Kotlin)
fun sendMessage(phone: String, message: String) {
    // 1. Buka WhatsApp via Intent
    val uri = Uri.parse("https://api.whatsapp.com/send?phone=$phone&text=${URLEncoder.encode(message, "UTF-8")}")
    val intent = Intent(Intent.ACTION_VIEW, uri)
    intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK
    context.startActivity(intent)

    // 2. Di AccessibilityService, cari tombol "Send"
    // Tunggu sampai jendela chat terbuka
    val rootNode = rootInActiveWindow ?: return
    
    // Cari tombol kirim berdasarkan Content Description atau ID (WhatsApp Resmi)
    val sendButtons = rootNode.findAccessibilityNodeInfosByViewId("com.whatsapp:id/send")
    if (sendButtons.isNotEmpty()) {
        sendButtons[0].performAction(AccessibilityNodeInfo.ACTION_CLICK)
        // Laporkan sukses ke server
        reportStatus(taskId, "sent")
    }
}
```

## 4. Langkah Pengerjaan Developer
1. **Fase 1:** Implementasi UI Login dan SharedPreferences.
2. **Fase 2:** Implementasi Foreground Service agar koneksi ke server tetap terjaga meski aplikasi di-minimize.
3. **Fase 3:** Implementasi Accessibility Service.
    - Cari node input text jika pesan belum otomatis terisi.
    - Cari node tombol kirim (Biasanya ID: `com.whatsapp:id/send`).
4. **Fase 4:** Penanganan File/Gambar.
    - Gunakan `FileProvider` untuk mendownload gambar dari URL API dan membagikannya ke WhatsApp.

## 5. Izin (Permissions) yang Dibutuhkan
```xml
<uses-permission android:name="android.permission.INTERNET" />
<uses-permission android:name="android.permission.FOREGROUND_SERVICE" />
<uses-permission android:name="android.permission.BIND_ACCESSIBILITY_SERVICE" />
```

---
**Catatan untuk Developer:**
Aplikasi WhatsApp sering melakukan update UI. Gunakan metode pencarian Node yang fleksibel (misal: mencari berdasarkan teks atau posisi jika ID berubah).
