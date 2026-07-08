import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Absensi.vue'
with open(filepath, 'r') as f:
    content = f.read()

# Define the start and end of the block we want to replace
start_marker = "<!-- PANDUAN: SUPERVISOR -->"
end_marker = "</div>\n                    </div>"

# Find the indices
start_idx = content.find(start_marker)
# Find the exact </div> that closes the PANDUAN: SUPERVISOR block
# The end marker should be carefully located.
# Better to find the index of <!-- PANDUAN: SUPERVISOR --> and then the next </div>\n</div> which indicates the end of the entire v-show div.

end_idx = content.find('</div>\n                    </div>\n', start_idx)

if start_idx == -1 or end_idx == -1:
    print("Could not find markers")
    exit(1)

new_content = """<!-- PANDUAN: SUPERVISOR -->
    <div v-else-if="settingsSubTab === 'supervisor'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Manajemen Supervisor ini adalah fitur krusial yang dirancang khusus untuk mendelegasikan tugas HRD agar Anda tidak kewalahan mengurus semua hal sendirian, terutama jika perusahaan/sekolah Anda memiliki banyak karyawan/staf.') }}</p>

        <p class="fw-bold mb-3">{{ __('Berikut adalah penjelasan detail sedetail-detailnya mengenai alur kerja dan fungsi halaman Supervisor ini:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #ef4444;"><i class="fas fa-bullseye me-2"></i>1. {{ __('Tujuan Utama Fitur Supervisor') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('Fitur ini memungkinkan Anda memberikan "wewenang sebagian" kepada Manajer, Kepala Departemen, atau Kepala Sekolah untuk menyetujui atau menolak permohonan Cuti & Izin dari bawahan mereka, tanpa harus memberikan akses masuk ke Dashboard Utama HRD.') }}</p>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-3" style="color: #ef4444;"><i class="fas fa-cogs me-2"></i>2. {{ __('Bagaimana Cara Kerjanya?') }}</h6>
            
            <p class="fw-semibold text-slate-700 mt-2 mb-1" style="color: #334155;">{{ __('Membuat Akses Supervisor:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-1">{{ __('Anda klik tombol biru "+ Tambah SPV".') }}</li>
                <li class="mb-1">{{ __('Masukkan Nama Supervisor (misal: "Bpk. Budi - Manajer IT").') }}</li>
                <li class="mb-1">{{ __('Buat PIN 6 Angka unik untuk beliau (misal: 123456).') }}</li>
                <li>{{ __('Pilih Departemen Akses mana saja yang menjadi bawahan beliau (misal: hanya departemen "IT" dan "Design").') }}</li>
            </ul>

            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Portal Khusus Supervisor (Terpisah dari HRD):') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-1">{{ __('Setelah dibuat, sistem akan otomatis menghasilkan sebuah Tautan (Link) khusus untuk supervisor Anda (contoh: domain-anda.com/spv).') }}</li>
                <li class="mb-1">{{ __('Anda cukup membagikan link tersebut beserta PIN-nya ke Bpk. Budi.') }}</li>
                <li>{{ __('Bpk. Budi tidak perlu email/password yang rumit, cukup buka link tersebut di HP/Laptop dan masukkan PIN 123456.') }}</li>
            </ul>

            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Wewenang di dalam Portal Supervisor:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-1">{{ __('Setelah Bpk. Budi login, beliau hanya bisa melihat pengajuan izin & cuti dari karyawan yang berada di departemen "IT" dan "Design" saja.') }}</li>
                <li class="mb-1">{{ __('Bpk. Budi tidak akan bisa melihat data departemen lain (misal: "Keuangan" atau "Marketing").') }}</li>
                <li>{{ __('Beliau bisa mengklik tombol "Setujui (Approve)" atau "Tolak (Reject)" beserta menuliskan alasannya secara langsung dari portal tersebut.') }}</li>
            </ul>

            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Sinkronisasi Otomatis ke HRD:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-1">{{ __('Begitu Bpk. Budi menekan "Setujui" di portalnya, data tersebut akan otomatis tersinkronisasi secara real-time ke Dashboard Utama Anda (HRD).') }}</li>
                <li>{{ __('Di laporan absensi Anda, permohonan tersebut akan langsung berubah status menjadi "Disetujui" tanpa perlu Anda yang repot menekan tombol approve lagi.') }}</li>
            </ul>
        </div>

        <div class="mb-0 p-4 rounded-3" style="background-color: rgba(239, 68, 68, 0.05); border-left: 4px solid #ef4444;">
            <h6 class="fw-bold mb-3" style="color: #b91c1c;"><i class="fas fa-lightbulb me-2"></i>{{ __('Keuntungan Fitur Ini:') }}</h6>
            <ul class="text-muted mb-0" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('HRD Bebas Stres:') }}</strong> {{ __('Anda tidak perlu lagi menjadi leher botol (bottleneck) untuk setiap urusan izin bawahan.') }}</li>
                <li class="mb-2"><strong>{{ __('Privasi Data Terjaga:') }}</strong> {{ __('Supervisor hanya melihat data anak buahnya, sementara rahasia data penggajian atau karyawan divisi lain tetap aman di tangan Anda.') }}</li>
                <li><strong>{{ __('Proses Lebih Cepat:') }}</strong> {{ __('Karyawan mendapat kepastian izin lebih cepat karena disetujui langsung oleh atasan langsung mereka.') }}</li>
            </ul>
        </div>
    </div>
"""

final_content = content[:start_idx] + new_content + content[end_idx:]

with open(filepath, 'w') as f:
    f.write(final_content)

print("Supervisor Panduan successfully updated!")
