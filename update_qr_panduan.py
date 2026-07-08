import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Absensi.vue'
with open(filepath, 'r') as f:
    content = f.read()

# Define the start and end of the block we want to replace
start_marker = "<!-- PANDUAN: QR CODE -->"
end_marker = "<!-- PANDUAN: ADMS -->"

# Find the indices
start_idx = content.find(start_marker)
end_idx = content.find(end_marker)

if start_idx == -1 or end_idx == -1:
    print("Could not find markers")
    exit(1)

new_content = """<!-- PANDUAN: QR CODE -->
    <div v-else-if="settingsSubTab === 'qr'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman QR Code Absen ini adalah solusi absensi modern yang paling praktis, hemat biaya (karena 100% gratis), dan sangat higienis karena contactless (tanpa sentuhan fisik). Fitur ini sangat cocok jika Anda tidak ingin membeli mesin absensi fingerprint fisik yang mahal.') }}</p>

        <p class="fw-bold mb-3">{{ __('Berikut adalah penjelasan detail mengenai halaman ini dan cara menggunakannya:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #8b5cf6;"><i class="fas fa-mobile-alt me-2"></i>1. {{ __('Apa Fungsi Utama Halaman Ini?') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Halaman ini menyediakan "Pintu Masuk" (Akses) bagi karyawan atau siswa Anda untuk melakukan absensi (pencatatan jam masuk/pulang) menggunakan Smartphone (HP) mereka masing-masing.') }}</p>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Di halaman ini, sistem membuatkan akses khusus untuk perusahaan/sekolah Anda dalam dua bentuk:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Tautan (Link/URL):') }}</strong> {{ __('Berupa teks panjang (seperti https://aiwhat.in/attendance-tap?merchant_id=...).') }}</li>
                <li><strong>{{ __('QR Code:') }}</strong> {{ __('Berupa gambar barcode kotak hitam-putih yang bisa dipindai oleh kamera HP. Keduanya memiliki fungsi yang sama persis, QR code hanyalah bentuk visual dari Tautan tersebut agar mudah di-scan.') }}</li>
            </ul>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #8b5cf6;"><i class="fas fa-rocket me-2"></i>2. {{ __('Bagaimana Cara Menggunakannya?') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Ada dua skenario penggunaan yang bisa Anda terapkan di lapangan:') }}</p>
            
            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Skenario A: Disebar via WhatsApp (Paling Praktis untuk WFH/Remote)') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Anda bisa menyalin (klik tombol copy biru) Tautan/Link tersebut.') }}</li>
                <li>{{ __('Lalu sebarkan ke dalam Grup WhatsApp Karyawan/Siswa.') }}</li>
                <li>{{ __('Karyawan tinggal mengklik link tersebut dari HP mereka setiap pagi untuk absen (foto selfie & rekam lokasi).') }}</li>
            </ul>

            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Skenario B: Dicetak & Ditempel di Dinding Kantor (Paling Disarankan)') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Anda bisa men-screenshot atau menyimpan gambar QR Code tersebut.') }}</li>
                <li>{{ __('Cetak QR Code tersebut menggunakan printer kertas biasa (boleh dilaminating agar awet).') }}</li>
                <li>{{ __('Tempelkan kertas QR Code tersebut di dinding dekat pintu masuk kantor, meja resepsionis, atau gerbang sekolah.') }}</li>
                <li>{{ __('Saat karyawan/siswa tiba di lokasi, mereka cukup membuka aplikasi Kamera di HP mereka, lalu mengarahkan kamera ke kertas QR Code tersebut (Scan Me).') }}</li>
                <li>{{ __('HP mereka akan otomatis membuka halaman web absensi, dan mereka tinggal klik "Tap Absen".') }}</li>
            </ul>
        </div>

        <div class="mb-4 p-4 rounded-3" style="background-color: rgba(139, 92, 246, 0.05); border-left: 4px solid #8b5cf6;">
            <h6 class="fw-bold mb-3" style="color: #7c3aed;"><i class="fas fa-lightbulb me-2"></i>{{ __('Keunggulan Utama Absensi QR Code:') }}</h6>
            <ul class="text-muted mb-0" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Hemat Anggaran 100%:') }}</strong> {{ __('Tidak perlu membeli perangkat keras (hardware) mesin absensi, kabel LAN, atau membongkar tembok.') }}</li>
                <li class="mb-2"><strong>{{ __('Bebas Antre di Pagi Hari:') }}</strong> {{ __('Jika memakai mesin sidik jari, 20 orang harus antre satu-satu. Dengan QR Code yang ditempel di dinding, 20 orang bisa men-scan barcode yang sama secara bersamaan dari jarak beberapa meter.') }}</li>
                <li class="mb-2"><strong>{{ __('Higienis:') }}</strong> {{ __('Tidak ada risiko penularan virus dari mesin sidik jari yang disentuh ratusan orang secara bergantian.') }}</li>
                <li><strong>{{ __('Aman & Anti-Kecurangan:') }}</strong> {{ __('Walaupun QR Code ini bisa difoto dan dikirim ke teman, Anda tidak perlu khawatir! Jika fitur Lokasi & Radius (Geofence) Anda aktifkan, karyawan yang men-scan QR Code dari rumahnya tetap akan ditolak oleh sistem karena GPS HP-nya mendeteksi ia berada di luar radius kantor.') }}</li>
            </ul>
        </div>
        
        <p class="mb-0 fw-bold text-slate-800">{{ __('Singkatnya, ini adalah cara paling cepat, modern, dan murah untuk mendigitalisasi absensi di tempat Anda.') }}</p>
    </div>

    """

final_content = content[:start_idx] + new_content + content[end_idx:]

with open(filepath, 'w') as f:
    f.write(final_content)

print("QR Code Panduan successfully updated!")
