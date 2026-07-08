DOKUMENTASI MOBILE AGENT DEVELOPMENT.md

Dokumen ini berisi panduan teknis dan tahapan pengembangan untuk mengintegrasikan pengiriman pesan WhatsApp via aplikasi Android (Mobile Agent) ke dalam platform **aiwhat.in**.

## 1. Konsep Dasar
**Mobile Agent** adalah metode pengiriman pesan di mana beban kerja pengiriman dipindahkan dari server ke perangkat Android user. Aplikasi Android (APK) akan bertindak sebagai "robot" yang mengoperasikan aplikasi WhatsApp resmi menggunakan **Accessibility Service**.

## 2. Arsitektur Sistem
Sistem ini menggunakan model **Cloud-to-Phone Bridge**:
- **Laravel Server:** Menyimpan antrean pesan, jadwal, dan kontak.
- **Android APK:** Mengambil data dari server via API dan mengeksekusi pengiriman di HP.
- **Communication:** Menggunakan REST API (Polling) atau WebSockets/FCM (Push).

---

## 3. Tahapan Pengembangan (Step-by-Step)

### FASE 1: Backend & API Preparation (Laravel)
Bagian ini berfokus pada penyediaan "Pintu" di server agar bisa diakses oleh APK.
- [ ] **Database Migration:** Menambah kolom `sending_method` (Enum: 'cloud', 'mobile') pada tabel `messages`.
- [ ] **Device Registration:** Membuat sistem token unik untuk setiap HP yang terhubung.
- [ ] **API Endpoints:**
    - `POST /api/v1/agent/login`: Validasi akun user di APK.
    - `GET /api/v1/agent/pending-tasks`: Mengambil 10-50 pesan yang siap dikirim.
    - `POST /api/v1/agent/report-status`: Update status pesan (Sent/Failed) dari APK ke Server.

### FASE 2: Pengembangan Aplikasi Android (APK Native)
Memerlukan pengembangan menggunakan Java/Kotlin (Android Studio) atau Flutter.
- [ ] **Core Engine:** Implementasi `AccessibilityService` untuk mendeteksi elemen UI WhatsApp (tombol search, kolom input, tombol kirim).
- [ ] **Task Manager:** Logika untuk mendownload gambar/file dari URL server ke storage lokal HP.
- [ ] **Background Persistence:** Implementasi `Foreground Service` agar aplikasi tidak dimatikan oleh sistem Android saat HP standby.
- [ ] **Security:** Implementasi enkripsi data saat pengiriman dari server ke APK.

### FASE 3: Integrasi Dashboard User (Web)
- [ ] **UI Selection:** Menambah opsi pilihan metode pengiriman di form "Create Campaign".
- [ ] **Real-time Monitoring:** Menampilkan status "HP Online/Offline" dan progress bar pengiriman yang sedang berjalan di HP user.
- [ ] **Log Pengiriman:** Menampilkan histori pengiriman khusus jalur Mobile Agent.

### FASE 4: Quality Assurance (Testing)
- [ ] **Stress Test:** Mengirim 1000+ pesan untuk menguji ketahanan RAM HP dan kestabilan APK.
- [ ] **Connectivity Test:** Menguji transisi koneksi (pindah dari Wi-Fi ke Data) saat proses pengiriman berlangsung.
- [ ] **WA Version Compatibility:** Memastikan APK tetap bekerja saat aplikasi WhatsApp update.

---

## 4. Keunggulan Teknis
1. **Anti-Ban:** Karena menggunakan aplikasi resmi WhatsApp, risiko deteksi bot sangat rendah.
2. **Server Efficiency:** RAM server tidak terbebani proses emulasi browser (Baileys/Puppeteer).
3. **Multimedia Support:** Mendukung pengiriman Gambar, Video, PDF, dan Voice Note secara native.

## 5. Tantangan & Solusi
| Tantangan | Solusi |
| :--- | :--- |
| Android Battery Optimizer mematikan APK | Gunakan *Foreground Service* & minta user *Whitelist* aplikasi. |
| Layar HP harus menyala/unlocked | Gunakan *WakeLock API* atau instruksikan user mematikan pengunci layar saat proses broadcast. |
| Perubahan UI WhatsApp | Gunakan *Dynamic Resource ID* atau *Text-based searching* pada elemen UI. |

---
*Dokumen ini dibuat pada: 2 Mei 2026*
*Status: Perencanaan (Planning)*
