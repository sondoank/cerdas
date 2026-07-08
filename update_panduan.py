import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Absensi.vue'
with open(filepath, 'r') as f:
    content = f.read()

# Define the start and end of the block we want to replace
start_marker = '<div v-show="showSettingsGuide" class="p-4 bg-white text-slate-700" style="text-align: justify;">'
end_marker = '<!-- MODAL: IMPORT EMPLOYEE CSV -->'

# Find the indices
start_idx = content.find(start_marker)
end_idx = content.find(end_marker)

if start_idx == -1 or end_idx == -1:
    print("Could not find markers")
    exit(1)

# Find the closing </div></div> of the Master Panduan block just before the end_marker
# The end_marker is after the Master Panduan. So we need to cut up to the end of the showSettingsGuide div.
# We will just replace everything from start_marker to the last </div> before end_marker.

# Let's extract the part from start_marker to end_marker
block_to_replace = content[start_idx:end_idx]

# Find the last </div></div> which closes the Master Panduan
last_divs = block_to_replace.rfind('</div>\n                    </div>')
if last_divs != -1:
    replace_end_idx = start_idx + last_divs + len('</div>\n                    </div>')
else:
    print("Could not find end of Master Panduan")
    exit(1)

new_content = """<div v-show="showSettingsGuide" class="p-4 bg-white text-slate-700" style="text-align: justify;">

    <!-- PANDUAN: UMUM -->
    <div v-if="settingsSubTab === 'umum'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Pengaturan Umum & Terminologi ini ibarat "Pusat Bahasa" untuk seluruh sistem absensi Anda. Fungsinya sangat sederhana namun dampaknya sangat besar: Menyesuaikan bahasa sistem agar terasa lebih personal dan cocok dengan budaya tempat Anda bekerja.') }}</p>
        
        <p class="fw-bold mb-2">{{ __('Berikut adalah penjelasan detail mengenai kedua fitur utama di halaman ini:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #3b82f6;"><i class="fas fa-graduation-cap me-2"></i>1. {{ __('Tipe Kelembagaan UI') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('AiWhat dirancang agar fleksibel dan bisa dipakai oleh berbagai macam instansi, mulai dari pabrik baja hingga taman kanak-kanak. Oleh karena itu, fitur ini hadir agar teks di dalam aplikasi (menu, tombol, tabel) bisa berubah secara otomatis:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Pilihan "Perusahaan / Kantor":') }}</strong> {{ __('Jika Anda memilih ini, sistem akan menggunakan bahasa dunia kerja (korporat). Anda akan melihat kata-kata seperti "Karyawan", "Departemen", dan "HRD" di seluruh penjuru aplikasi. Sangat cocok untuk PT, CV, UMKM, Klinik, atau Pabrik.') }}</li>
                <li><strong>{{ __('Pilihan "Sekolah / Akademik":') }}</strong> {{ __('Jika Anda memilih ini, dengan sekali klik sistem akan langsung berubah wujud menjadi sistem akademik! Kata "Karyawan" akan otomatis berubah menjadi "Siswa/Mahasiswa", dan kata "Departemen" akan berubah menjadi "Kelas/Fakultas". Sangat ideal jika Anda mengelola absensi untuk Sekolah, Kampus, atau Bimbingan Belajar.') }}</li>
            </ul>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #3b82f6;"><i class="fas fa-id-badge me-2"></i>2. {{ __('Istilah ID Karyawan') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Setiap instansi memiliki sebutan yang berbeda-beda untuk "Nomor Unik" anggotanya. Di sinilah Anda bisa mengubah sebutan tersebut:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Secara default (bawaan), sistem menggunakan istilah') }} <strong>NIP/NIK</strong>.</li>
                <li>{{ __('Namun, jika Anda mengelola pabrik, Anda bisa mengubah teksnya menjadi') }} <strong>"No. Badge"</strong>.</li>
                <li>{{ __('Jika Anda mengelola sekolah, Anda bisa menggantinya menjadi') }} <strong>"NISN"</strong> {{ __('atau') }} <strong>"NIM"</strong>.</li>
                <li>{{ __('Jika Anda mengelola PNS, Anda bisa menggantinya menjadi') }} <strong>"NIP Pegawai"</strong>.</li>
            </ul>
            <p class="mt-3 mb-0 text-muted" style="line-height: 1.6;"><strong>{{ __('Apa dampaknya jika ini diubah?') }}</strong> {{ __('Setiap kali Anda men-download laporan Excel, mengekspor PDF absensi, mencetak Slip Gaji, atau melihat tabel data di aplikasi, judul kolomnya tidak akan lagi bertuliskan "NIP/NIK", melainkan akan berubah mengikuti kata yang Anda ketikkan di kotak ini. Laporan Anda jadi terlihat jauh lebih rapi dan profesional!') }}</p>
        </div>

        <div class="p-3 bg-light rounded-3 mb-3 text-muted small" style="border-left: 4px solid #3b82f6;">
            <em>{{ __('(Adapun kotak biru di sebelah kanan yang bertuliskan "Pusat Kendali Terminologi" hanyalah sebuah banner ilustrasi interaktif untuk mempercantik tampilan halaman dan menegaskan fungsi halaman ini).') }}</em>
        </div>

        <p class="mb-0 fw-bold text-slate-800">{{ __('Sangat praktis bukan? Dengan halaman ini, sistem absensi AiWhat benar-benar bisa "bunglon" menyesuaikan diri dengan bentuk instansi Anda!') }}</p>
    </div>

    <!-- PANDUAN: GEOFENCE -->
    <div v-else-if="settingsSubTab === 'geofence'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Lokasi & Radius (Geofence) ini adalah "Jantung Keamanan" dari sistem absensi online. Halaman ini dirancang khusus untuk mencegah kecurangan (seperti absen dari rumah, atau saat masih di jalan).') }}</p>
        
        <p class="fw-bold mb-2">{{ __('Berikut adalah penjelasan detail fungsi halaman ini:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #10b981;"><i class="fas fa-map-marker-alt me-2"></i>1. {{ __('Apa itu Fitur Geofencing?') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('Geofencing (Pagar Virtual) adalah teknologi yang membuat sebuah "lingkaran tak terlihat" di atas peta di sekitar area kantor atau sekolah Anda. Jika karyawan berada di dalam lingkaran tersebut, tombol absen di HP mereka akan berfungsi. Namun jika mereka berada di luar garis lingkaran tersebut, sistem akan menolak pengajuan absen mereka.') }}</p>
        </div>

        <div class="mb-0">
            <h6 class="fw-bold mb-2" style="color: #10b981;"><i class="fas fa-cog me-2"></i>2. {{ __('Cara Pengaturan') }}</h6>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Peta Interaktif:') }}</strong> {{ __('Geser pin biru 📍 tepat ke atas gedung kantor Anda. Ini jauh lebih akurat daripada sekadar mengetik alamat teks.') }}</li>
                <li class="mb-2"><strong>{{ __('Ambil Lokasi Saya:') }}</strong> {{ __('Klik tombol ini jika Anda sedang berada di lokasi untuk otomatis mengunci posisi Anda saat ini sebagai titik pusat.') }}</li>
                <li><strong>{{ __('Jangkauan Radius:') }}</strong> {{ __('Tentukan seberapa luas "lingkaran pagar virtual" Anda. Untuk ruko kecil, 20-50 meter sudah cukup. Untuk pabrik luas, bisa 100-300 meter.') }}</li>
            </ul>
        </div>
    </div>

    <!-- PANDUAN: QR CODE -->
    <div v-else-if="settingsSubTab === 'qr'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman QR Code Absen ini adalah solusi absensi modern yang paling praktis, hemat biaya (karena 100% gratis), dan sangat higienis (contactless). Fitur ini sangat cocok jika Anda tidak ingin membeli mesin absensi fisik yang mahal.') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #8b5cf6;"><i class="fas fa-qrcode me-2"></i>1. {{ __('Fungsi Utama') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('Menyediakan "Pintu Masuk" bagi karyawan/siswa untuk melakukan absensi melalui Smartphone mereka. Sistem membuatkan akses dalam dua bentuk: Tautan (Link URL) untuk disebar via WhatsApp, atau QR Code untuk dicetak dan dipindai menggunakan kamera HP.') }}</p>
        </div>

        <div class="mb-0">
            <h6 class="fw-bold mb-2" style="color: #8b5cf6;"><i class="fas fa-print me-2"></i>2. {{ __('Cara Penggunaan Paling Disarankan') }}</h6>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Simpan gambar QR Code lalu cetak menggunakan printer biasa.') }}</li>
                <li>{{ __('Tempelkan kertas QR Code di dinding dekat pintu masuk atau resepsionis.') }}</li>
                <li>{{ __('Karyawan cukup membuka aplikasi Kamera di HP mereka dan mengarahkan ke kertas QR Code tersebut. HP mereka akan otomatis membuka halaman web absensi.') }}</li>
                <li>{{ __('Bebas Antre! Puluhan orang bisa scan barcode yang sama dari jarak beberapa meter secara bersamaan.') }}</li>
            </ul>
        </div>
    </div>

    <!-- PANDUAN: ADMS -->
    <div v-else-if="settingsSubTab === 'adms'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Mesin ADMS dirancang khusus bagi perusahaan yang masih menggunakan mesin absensi fisik (seperti ZKTeco, BioFinger, dll) namun ingin datanya masuk ke cloud (internet) secara otomatis.') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-server me-2"></i>1. {{ __('Apa itu Teknologi ADMS?') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('ADMS (Automatic Data Master Server) adalah protokol canggih. Mesin absensi fisik Anda cukup disambungkan ke Wi-Fi/LAN yang ada internetnya. Mesin akan langsung "melempar" data kehadiran karyawan ke server cloud secara instan dalam hitungan detik, tanpa butuh IP Publik atau koneksi kabel ke komputer HRD.') }}</p>
        </div>

        <div class="mb-0">
            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-plug me-2"></i>2. {{ __('Cara Menghubungkan Mesin') }}</h6>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Klik tombol "+ Daftarkan Mesin Baru" lalu masukkan Serial Number (SN) yang tertera di belakang mesin fisik Anda.') }}</li>
                <li>{{ __('Di mesin fisik Anda, masuk ke menu Pengaturan Jaringan/Cloud (ADMS) dan arahkan alamat server ke IP sistem AiWhat.') }}</li>
                <li>{{ __('Mulai saat itu juga, setiap kali karyawan menempelkan sidik jari di mesin, datanya akan langsung masuk ke Dashboard Anda secara real-time!') }}</li>
            </ul>
        </div>
    </div>

    <!-- PANDUAN: SUPERVISOR -->
    <div v-else-if="settingsSubTab === 'supervisor'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Manajemen Supervisor ini adalah fitur krusial yang dirancang khusus untuk mendelegasikan tugas HRD agar Anda tidak kewalahan mengurus semua hal sendirian.') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #ef4444;"><i class="fas fa-users-cog me-2"></i>1. {{ __('Tujuan Utama') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('Memungkinkan Anda memberikan "wewenang sebagian" kepada Manajer atau Kepala Departemen untuk menyetujui/menolak permohonan Cuti & Izin dari bawahan mereka, tanpa harus memberikan akses masuk ke Dashboard Utama HRD.') }}</p>
        </div>

        <div class="mb-0">
            <h6 class="fw-bold mb-2" style="color: #ef4444;"><i class="fas fa-link me-2"></i>2. {{ __('Bagaimana Cara Kerjanya?') }}</h6>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Tambahkan Supervisor baru, tentukan PIN 6 angka, dan pilih Departemen mana saja yang menjadi bawahan beliau.') }}</li>
                <li>{{ __('Sistem akan menghasilkan Link khusus. Supervisor cukup membuka link tersebut di HP dan login menggunakan PIN tadi.') }}</li>
                <li>{{ __('Supervisor HANYA bisa melihat dan menyetujui izin dari karyawan di departemen yang ditugaskan kepadanya. Rahasia data penggajian atau karyawan divisi lain tetap aman di tangan HRD.') }}</li>
                <li>{{ __('Persetujuan dari portal Supervisor akan otomatis tersinkronisasi ke Dashboard HRD.') }}</li>
            </ul>
        </div>
    </div>
</div>
                    </div>"""

final_content = content[:start_idx] + new_content + content[replace_end_idx:]

with open(filepath, 'w') as f:
    f.write(final_content)

print("Master Panduan successfully replaced with dynamic version!")
