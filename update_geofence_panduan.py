import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Absensi.vue'
with open(filepath, 'r') as f:
    content = f.read()

# Define the start and end of the block we want to replace
start_marker = "<!-- PANDUAN: GEOFENCE -->"
end_marker = "<!-- PANDUAN: QR CODE -->"

# Find the indices
start_idx = content.find(start_marker)
end_idx = content.find(end_marker)

if start_idx == -1 or end_idx == -1:
    print("Could not find markers")
    exit(1)

new_content = """<!-- PANDUAN: GEOFENCE -->
    <div v-else-if="settingsSubTab === 'geofence'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Lokasi & Radius (Geofence) ini adalah "Jantung Keamanan" dari sistem absensi online. Halaman ini dirancang khusus untuk mencegah kecurangan (seperti karyawan yang absen dari tempat tidur di rumah, atau absen saat masih di jalan/terjebak macet).') }}</p>
        
        <p class="fw-bold mb-3">{{ __('Berikut adalah penjelasan sedetail-detailnya mengenai fungsi dan cara kerja halaman ini:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #10b981;"><i class="fas fa-map-marker-alt me-2"></i>1. {{ __('Apa itu Fitur Geofencing?') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('Geofencing (Pagar Virtual) adalah teknologi yang membuat sebuah "lingkaran tak terlihat" di atas peta di sekitar area kantor atau sekolah Anda. Jika karyawan berada di dalam lingkaran tersebut, tombol absen di HP mereka akan berfungsi. Namun jika mereka berada di luar garis lingkaran tersebut (meskipun hanya selisih 5 meter), sistem akan menolak pengajuan absen mereka.') }}</p>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #10b981;"><i class="fas fa-cog me-2"></i>2. {{ __('Penjelasan Bagian-Bagian di Halaman Ini') }}</h6>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Peta Interaktif (Kolom Kanan):') }}</strong> {{ __('Ini adalah peta visual yang bisa Anda geser-geser (drag & drop). Anda bisa memindahkan Pin Biru 📍 tepat ke atas gedung kantor atau sekolah Anda. Ini jauh lebih akurat daripada sekadar mengetik alamat teks.') }}</li>
                <li class="mb-2"><strong>{{ __('Tombol "Ambil Lokasi Saya saat ini":') }}</strong> {{ __('Jika Anda kebetulan sedang menyetting sistem ini sambil duduk manis di ruang HRD/Kepala Sekolah, Anda cukup klik tombol ini. Peta dan koordinat akan otomatis mengunci posisi Anda saat ini sebagai titik pusat kantor.') }}</li>
                <li class="mb-2"><strong>{{ __('Koordinat Pusat GPS (Latitude & Longitude):') }}</strong> {{ __('Saat Anda menggeser pin di peta, angka-angka rumit di kotak ini akan berubah secara otomatis. Angka ini adalah titik nol (pusat) dari bangunan kantor Anda. Jika Anda sudah punya data koordinat pasti dari Google Maps, Anda juga bisa mengetikkannya secara manual di kotak ini.') }}</li>
                <li class="mb-2"><strong>{{ __('Jangkauan Radius (Meter):') }}</strong> {{ __('Ini adalah penentu seberapa luas "lingkaran pagar virtual" Anda.') }}
                    <ul class="mt-2 text-muted" style="list-style-type: circle; padding-left: 1.2rem;">
                        <li>{{ __('Jika kantor Anda berupa ruko kecil, angka 20 - 50 meter sudah cukup.') }}</li>
                        <li>{{ __('Jika kantor Anda berupa pabrik luas, kampus, atau ada lahan parkir yang agak jauh dari pintu masuk, Anda bisa memperbesarnya menjadi 100 - 300 meter.') }}</li>
                    </ul>
                </li>
            </ul>
            <div class="p-3 bg-light rounded-3 mb-0 text-muted small" style="border-left: 4px solid #10b981;">
                <em>{{ __('(Perhatian: Sebaiknya jangan diset terlalu sempit seperti 5 meter, karena GPS HP karyawan kadang memiliki tingkat akurasi yang meleset sedikit tergantung cuaca dan sinyal).') }}</em>
            </div>
        </div>
        
        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #10b981;"><i class="fas fa-rocket me-2"></i>3. {{ __('Bagaimana Cara Kerjanya di Sisi Karyawan?') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Saat karyawan Anda membuka tautan/scan QR Code untuk absen pagi, sistem akan meminta Izin Akses Lokasi (GPS) di HP mereka. Sistem kemudian menghitung jarak (dalam hitungan meter) antara posisi HP karyawan tersebut dengan "Koordinat Pusat GPS" yang sudah Anda atur di halaman ini.') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Jika jaraknya 45 meter (dan batas radius Anda 50 meter)') }} ➡️ <strong>{{ __('Absen Diterima') }} ✅</strong></li>
                <li>{{ __('Jika jaraknya 52 meter (dan batas radius Anda 50 meter)') }} ➡️ <strong>{{ __('Absen Ditolak') }} ❌</strong> <em>{{ __('(Muncul peringatan: Anda berada di luar jangkauan kantor).') }}</em></li>
            </ul>
        </div>
        
        <p class="mb-0 fw-bold text-slate-800">{{ __('Dengan fitur ini, Anda bisa tidur tenang karena Anda tahu persis bahwa setiap karyawan yang berhasil tercatat kehadirannya, benar-benar sudah memijakkan kakinya di area perusahaan Anda!') }}</p>
    </div>

    """

final_content = content[:start_idx] + new_content + content[end_idx:]

with open(filepath, 'w') as f:
    f.write(final_content)

print("Geofence Panduan successfully updated!")
