import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Absensi.vue'
with open(filepath, 'r') as f:
    content = f.read()

# Define the start and end of the block we want to replace
start_marker = "<!-- PANDUAN: ADMS -->"
end_marker = "<!-- PANDUAN: SUPERVISOR -->"

# Find the indices
start_idx = content.find(start_marker)
end_idx = content.find(end_marker)

if start_idx == -1 or end_idx == -1:
    print("Could not find markers")
    exit(1)

new_content = """<!-- PANDUAN: ADMS -->
    <div v-else-if="settingsSubTab === 'adms'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Mesin ADMS ini adalah salah satu fitur paling canggih di sistem ini, dirancang khusus bagi perusahaan atau sekolah yang masih menggunakan mesin absensi fisik (seperti mesin sidik jari/wajah merk ZKTeco, BioFinger, Solution, dll) namun ingin datanya masuk ke cloud (internet) secara otomatis.') }}</p>

        <p class="fw-bold mb-3">{{ __('Berikut adalah penjelasan detail mengenai halaman ini dan cara kerjanya:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-network-wired me-2"></i>1. {{ __('Apa itu Teknologi ADMS?') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('ADMS (Automatic Data Master Server) adalah protokol canggih di mesin absensi modern. Zaman dulu, mesin sidik jari harus dicolok kabel USB ke komputer HRD atau butuh koneksi LAN lokal untuk menarik data secara manual (ditarik pakai flashdisk atau aplikasi desktop). Dengan ADMS, mesin absensi fisik Anda cukup disambungkan ke Wi-Fi atau kabel LAN yang ada internetnya. Mesin tersebut akan langsung "melempar" data kehadiran karyawan ke server cloud (sistem ini) secara instan dalam hitungan detik.') }}</p>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-cogs me-2"></i>2. {{ __('Fungsi Halaman Ini') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('Halaman ini adalah Pusat Kontrol (Hub) untuk menghubungkan mesin-mesin fisik Anda yang ada di kantor/cabang ke dalam sistem cloud ini. Jika Anda memiliki 5 cabang toko/kantor dengan masing-masing 1 mesin sidik jari, Anda bisa mendaftarkan dan memantau kelima mesin tersebut dari satu halaman ini.') }}</p>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-rocket me-2"></i>3. {{ __('Bagaimana Cara Kerjanya?') }}</h6>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Daftarkan Mesin:') }}</strong> {{ __('Anda cukup menekan tombol biru "+ Daftarkan Mesin Baru".') }}</li>
                <li class="mb-2"><strong>{{ __('Masukkan Serial Number (SN):') }}</strong> {{ __('Sistem akan meminta Anda memasukkan Serial Number (SN) dari mesin fisik Anda (biasanya ada di stiker belakang mesin). Ini berfungsi sebagai "KTP" mesin agar sistem mengenali mesin milik Anda.') }}</li>
                <li class="mb-2"><strong>{{ __('Koneksi Terjalin:') }}</strong> {{ __('Setelah didaftarkan, di layar mesin fisik Anda (pada menu pengaturan jaringan/ADMS), Anda cukup mengarahkan alamat server-nya ke sistem ini.') }}</li>
                <li><strong>{{ __('Sinkronisasi Otomatis:') }}</strong> {{ __('Selesai! Mulai saat itu juga, setiap kali karyawan menempelkan sidik jari di mesin, datanya akan langsung masuk ke Dashboard Anda.') }}</li>
            </ul>
        </div>

        <div class="mb-4 p-4 rounded-3" style="background-color: rgba(245, 158, 11, 0.05); border-left: 4px solid #f59e0b;">
            <h6 class="fw-bold mb-3" style="color: #d97706;"><i class="fas fa-lightbulb me-2"></i>{{ __('Keunggulan Utama Menggunakan ADMS:') }}</h6>
            <ul class="text-muted mb-0" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Tanpa IP Publik / VPN (Anti Ribet):') }}</strong> {{ __('Anda tidak perlu berlangganan internet mahal dengan IP Publik statis, tidak perlu setting router/port forwarding yang rumit. Pakai koneksi tethering hotspot dari HP pun mesin bisa terhubung!') }}</li>
                <li class="mb-2"><strong>{{ __('Notifikasi WhatsApp Real-time:') }}</strong> {{ __('Karena datanya terkirim dalam 1 detik, sistem ini bisa langsung mengirimkan notifikasi WhatsApp kepada karyawan atau orang tua (jika sekolah) tepat di detik mereka menempelkan jarinya di mesin.') }}</li>
                <li><strong>{{ __('Tarik Data Otomatis:') }}</strong> {{ __('HRD tidak perlu lagi keliling ke mesin-mesin di setiap cabang setiap akhir bulan hanya untuk menarik data absen pakai flashdisk.') }}</li>
            </ul>
        </div>
        
        <p class="mb-0 fw-bold text-slate-800">{{ __('Singkatnya, halaman ini adalah "jembatan ajaib" yang menyulap mesin sidik jari jadul/fisik Anda di kantor menjadi mesin cerdas yang terhubung ke sistem online secara otomatis!') }}</p>
    </div>

    """

final_content = content[:start_idx] + new_content + content[end_idx:]

with open(filepath, 'w') as f:
    f.write(final_content)

print("ADMS Panduan successfully updated!")
