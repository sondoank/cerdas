import json

new_translations = {
  "Halaman ini adalah pusat eksekusi penggajian bulanan. Sistem AiWhat merangkum semua data kehadiran, kinerja, dan pengaturan finansial untuk menghitung <i>Take Home Pay</i> secara otomatis dan presisi.": "This page is the center for monthly payroll execution. AiWhat System summarizes all attendance, performance, and financial settings to calculate <i>Take Home Pay</i> automatically and accurately.",
  
  "1. Kalkulasi Cerdas (Auto-Calculate)": "1. Smart Calculation (Auto-Calculate)",
  "<strong>Sistem Absensi (Mode Otomatis):</strong> Jika sakelar berada di 'Sistem Absensi', sistem otomatis mengambil rekapan absensi dari mesin (hari hadir, denda telat, mangkir, lembur).": "<strong>Attendance System (Auto Mode):</strong> If the switch is on 'Attendance System', the system automatically takes attendance records from the machine (days present, late fines, absent, overtime).",
  "<strong>Manual & Excel:</strong> Gunakan mode ini jika Anda ingin menginput nominal gaji secara bebas tanpa terikat data mesin absensi.": "<strong>Manual & Excel:</strong> Use this mode if you want to input salary amounts freely without being tied to machine attendance data.",
  "<strong>Potong PPh 21 Otomatis (TER):</strong> Sistem kami sudah dilengkapi dengan kalkulator pajak TER terbaru. Jika diaktifkan, pajak akan dihitung progresif sesuai PTKP karyawan.": "<strong>Auto Tax Deduction PPh 21 (TER):</strong> Our system is equipped with the latest TER tax calculator. If enabled, taxes will be calculated progressively according to the employee's PTKP.",
  
  "2. Tabel Penggajian Karyawan": "2. Employee Payroll Table",
  "<strong>Data Real-Time:</strong> Semua nominal (Gaji Pokok, Tunjangan, Potongan, BPJS) diambil dari 'Kelompok Gaji' yang Anda atur di tab <i>Pengaturan HRD</i>.": "<strong>Real-Time Data:</strong> All amounts (Basic Salary, Allowances, Deductions, BPJS) are taken from the 'Salary Group' you set in the <i>HRD Settings</i> tab.",
  "<strong>Bonus KPI:</strong> Langsung terhubung dengan tab <i>KPI</i>. Jika karyawan mendapat status 'Sangat Baik', persentase bonus otomatis dikalikan gaji pokok dan masuk ke kolom ini.": "<strong>KPI Bonus:</strong> Directly connected with the <i>KPI</i> tab. If an employee gets an 'Excellent' status, the bonus percentage is automatically multiplied by the basic salary and entered into this column.",
  "<strong>Penyesuaian Manual:</strong> Kolom yang tidak terkunci (seperti Kasbon, THR, atau Reimburse) dapat Anda edit secara langsung (klik dua kali pada angka) sebelum di-finalisasi.": "<strong>Manual Adjustment:</strong> Unlocked columns (such as Cash Advance, THR, or Reimburse) can be edited directly (double click on the number) before finalizing.",
  "<strong>Gaji Bersih (Take Home Pay):</strong> Adalah hasil perhitungan mutlak: (Pendapatan Tetap + Variabel) - (Potongan Disiplin + Kewajiban + Pajak).": "<strong>Net Salary (Take Home Pay):</strong> Is the absolute calculation result: (Fixed Income + Variable) - (Disciplinary Deductions + Obligations + Taxes).",
  
  "3. Finalisasi & Simpan": "3. Finalize & Save",
  "<strong>Rilis & Kunci Gaji (Tombol Biru):</strong> WAJIB ditekan setelah semua perhitungan dirasa benar. Ini akan mengunci data agar tidak berubah jika ada absen nyasar, dan menyimpan riwayat slip gaji ke database.": "<strong>Release & Lock Salary (Blue Button):</strong> MUST be pressed after all calculations are correct. This will lock the data so it won't change if there are stray attendances, and save the salary slip history to the database.",
  "<strong>Peringatan:</strong> Setelah di-finalisasi, karyawan bisa men-download slip gaji mereka, atau Anda bisa menembakkannya via WhatsApp.": "<strong>Warning:</strong> After finalized, employees can download their payslips, or you can blast them via WhatsApp.",
  
  "4. Distribusi Slip Gaji (Blast WA Masal)": "4. Payslip Distribution (Mass WA Blast)",
  "<strong>Kirim dalam Satu Klik:</strong> Sistem akan membuat dokumen PDF E-Slip secara massal dan mengirimkannya ke nomor WhatsApp masing-masing karyawan beserta pesan kustom yang Anda buat di tab <i>Template</i>.": "<strong>Send in One Click:</strong> The system will create PDF E-Slip documents en masse and send them to the respective employees' WhatsApp numbers along with the custom message you created in the <i>Template</i> tab.",
  "<strong>Smart Blast:</strong> Sistem cukup cerdas untuk tidak mengirim ulang ke karyawan yang sudah meminta slip gajinya lebih dulu melalui Chatbot On-Demand.": "<strong>Smart Blast:</strong> The system is smart enough not to resend to employees who have already requested their payslips earlier via On-Demand Chatbot.",
  "<strong>Ekspor Laporan:</strong> Gunakan tombol 'Ekspor Excel/CSV' di kanan atas tabel untuk mendownload rekap penggajian untuk kebutuhan pelaporan keuangan perusahaan atau transfer bank (BCA KlikBisa, dll).": "<strong>Export Report:</strong> Use the 'Export Excel/CSV' button at the top right of the table to download the payroll recap for company financial reporting needs or bank transfers.",

  "Sistem KPI AiWhat menggunakan metode penilaian <b>dua arah (Objektif + Subjektif)</b> agar evaluasi karyawan transparan, adil, dan bebas dari bias personal.": "AiWhat's KPI System uses a <b>two-way (Objective + Subjective)</b> assessment method so employee evaluations are transparent, fair, and free from personal bias.",
  "1. Konsep Dasar (Formula 40:60)": "1. Basic Concept (40:60 Formula)",
  "<strong>40% Kedisiplinan (Objektif / Sistem):</strong> Poin ini dinilai murni oleh mesin. Sistem secara otomatis menghitung kehadiran karyawan (jam masuk, jam pulang, keterlambatan, absensi, mangkir) dari data GPS/QR/Mesin sidik jari.": "<strong>40% Discipline (Objective / System):</strong> This point is judged purely by the machine. The system automatically calculates employee attendance (clock in, clock out, tardiness, absence, truant) from GPS/QR/Fingerprint machine data.",
  "<strong>60% Kinerja (Subjektif / Manajer):</strong> Poin ini dinilai oleh Manajer atau HRD. Ruang bagi Anda untuk menilai kualitas kerja, pencapaian target penjualan, kerja sama tim, inisiatif, dan kepatuhan SOP yang tidak bisa diukur oleh mesin.": "<strong>60% Performance (Subjective / Manager):</strong> This point is judged by the Manager or HRD. Room for you to assess work quality, sales target achievements, teamwork, initiative, and SOP compliance which cannot be measured by machines.",
  "<strong>Hasil:</strong> Kombinasi keduanya menghasilkan <b>Skor Akhir KPI</b> (0–100) yang objektif dan sangat adil.": "<strong>Result:</strong> Combining the two produces a very fair and objective <b>Final KPI Score</b> (0–100).",

  "2. Panel Statistik (Kartu Ringkasan)": "2. Statistics Panel (Summary Cards)",
  "<strong>Rata-rata Kedisiplinan:</strong> Skor rata-rata kedisiplinan seluruh perusahaan. Angka rendah mengindikasikan banyak karyawan yang sering terlambat atau membolos bulan ini.": "<strong>Average Discipline:</strong> The company-wide average discipline score. A low number indicates many employees are often late or skip work this month.",
  "<strong>Evaluasi Selesai:</strong> Menunjukkan berapa karyawan yang sudah diberikan penilaian kinerja oleh manajer. Contoh: '5 / 20' artinya masih ada 15 karyawan yang belum dievaluasi.": "<strong>Evaluations Completed:</strong> Shows how many employees have been given performance assessments by managers. Example: '5 / 20' means 15 employees have not been evaluated.",
  "<strong>Rata-rata Skor Akhir:</strong> Skor gabungan (Sistem + Manajer) rata-rata seluruh karyawan — indikator performa keseluruhan perusahaan.": "<strong>Average Final Score:</strong> The average combined score (System + Manager) of all employees — a company-wide performance indicator.",

  "3. Tabel Penilaian Karyawan": "3. Employee Assessment Table",
  "<strong>Kedisiplinan (Sistem 40%):</strong> Terisi otomatis berdasarkan analisis data absensi karyawan selama sebulan penuh — tanpa campur tangan manusia.": "<strong>Discipline (System 40%):</strong> Automatically filled based on full month employee attendance data analysis — without human intervention.",
  "<strong>Kinerja (Manajer 60%):</strong> Klik tombol <i>Evaluasi</i> (ikon pensil) di baris karyawan, lalu berikan skor manual (skala 1–100) berdasarkan pencapaian target dan kualitas kerja.": "<strong>Performance (Manager 60%):</strong> Click the <i>Evaluate</i> button (pencil icon) in the employee row, then give a manual score (scale 1–100) based on target achievements and work quality.",
  "<strong>Skor Akhir KPI:</strong> Hasil penjumlahan poin Sistem + poin Manajer, menghasilkan nilai akhir 0 hingga 100.": "<strong>Final KPI Score:</strong> The sum of System points + Manager points, resulting in a final value from 0 to 100.",
  "<strong>Status & Tingkat Bonus:</strong> Sistem otomatis menentukan kategori bonus berdasarkan Skor Akhir KPI — langsung mempengaruhi perhitungan <i>Take Home Pay</i> di tab Payroll.": "<strong>Status & Bonus Level:</strong> The system automatically determines the bonus category based on the Final KPI Score — directly affecting the <i>Take Home Pay</i> calculation in the Payroll tab.",

  "4. Kategori Bonus KPI": "4. KPI Bonus Categories",
  "<strong>🏆 Sangat Baik (≥90):</strong> Bonus tertinggi — karyawan berprestasi luar biasa.": "<strong>🏆 Excellent (≥90):</strong> Highest bonus — outstanding performing employees.",
  "<strong>✅ Baik (70–89):</strong> Bonus standar — karyawan meets expectations well.": "<strong>✅ Good (70–89):</strong> Standard bonus — employees meet expectations well.",
  "<strong>⚠️ Cukup (50–69):</strong> Bonus minimal atau tanpa bonus — perlu pembinaan.": "<strong>⚠️ Fair (50–69):</strong> Minimal or no bonus — coaching needed.",
  "<strong>❌ Kurang (<50):</strong> Tanpa bonus — perlu evaluasi serius dan tindakan perbaikan.": "<strong>❌ Poor (<50):</strong> No bonus — serious evaluation and corrective action needed.",

  "5. Tips Penggunaan": "5. Usage Tips",
  "<strong>Evaluasi Rutin:</strong> Lakukan penilaian kinerja setiap bulan sebelum proses Payroll agar bonus KPI otomatis terhitung di slip gaji.": "<strong>Routine Evaluation:</strong> Perform performance assessments every month before Payroll processing so the KPI bonus is automatically calculated in the payslip.",
  "<strong>Filter & Cari:</strong> Gunakan filter departemen dan pencarian nama untuk menemukan karyawan dengan cepat di tabel.": "<strong>Filter & Search:</strong> Use the department filter and name search to find employees quickly in the table.",
  "<strong>Integrasi Payroll:</strong> Skor KPI langsung terhubung ke tab <span class='fw-semibold text-dark'>Payroll</span> — persentase bonus otomatis dihitung dan ditambahkan ke slip gaji saat Anda melakukan finalisasi.": "<strong>Payroll Integration:</strong> KPI scores are directly connected to the <span class='fw-semibold text-dark'>Payroll</span> tab — bonus percentages are automatically calculated and added to the payslip when you finalize.",

  "Halaman ini terbagi menjadi dua panel utama: <b>Area Kerja</b> (kiri) untuk mengatur template pesan dan konfigurasi, serta <b>Simulator</b> (kanan) untuk melihat pratinjau dan menguji pengiriman.": "This page is divided into two main panels: <b>Workspace</b> (left) to set message templates and configurations, and <b>Simulator</b> (right) to preview and test deliveries.",
  "1. Template Pesan Slip Gaji": "1. Payslip Message Template",
  "<strong>Kotak Pesan:</strong> Tulis pesan yang akan dikirim ke karyawan saat blast slip gaji. Mendukung format WhatsApp: <b>*tebal*</b>, <i>_miring_</i>, dan ~coret~.": "<strong>Message Box:</strong> Write the message to be sent to employees during payslip blast. Supports WhatsApp formatting: <b>*bold*</b>, <i>_italic_</i>, and ~strikethrough~.",
  "<strong>Tombol Parameter (+ [nama], + [bulan], dll):</strong> Klik tombol kecil di bawah kotak pesan untuk menyisipkan variabel otomatis. Saat dikirim, parameter ini diganti data asli karyawan, misalnya <span class='text-primary fw-semibold'>[nama]</span> → \"Budi Gunawan\", <span class='text-primary fw-semibold'>[gaji_bersih]</span> → \"Rp 4.500.000\".": "<strong>Parameter Buttons (+ [name], + [month], etc):</strong> Click the small button under the message box to insert automatic variables. When sent, these parameters are replaced with actual employee data, e.g. <span class='text-primary fw-semibold'>[nama]</span> → \"Budi Gunawan\", <span class='text-primary fw-semibold'>[gaji_bersih]</span> → \"Rp 4.500.000\".",
  "<strong>Label \"+PDF Otomatis\":</strong> Sistem akan otomatis membuat dokumen Slip Gaji dalam format PDF dan melampirkannya bersama pesan WA.": "<strong>\"+Auto PDF\" Label:</strong> The system will automatically generate a Payslip document in PDF format and attach it with the WA message.",
  
  "2. Interval & Jeda Blast": "2. Blast Interval & Pause",
  "<strong>Interval Antar Pesan:</strong> Atur jeda acak (min–max detik) antara setiap pengiriman pesan untuk menghindari blokir WhatsApp.": "<strong>Interval Between Messages:</strong> Set random delay (min–max seconds) between each message sent to avoid WhatsApp blocks.",
  "<strong>Jeda Istirahat:</strong> Setelah mengirim sejumlah pesan tertentu, sistem akan berhenti selama X detik sebelum melanjutkan.": "<strong>Rest Pause:</strong> After sending a certain number of messages, the system will pause for X seconds before resuming.",
  
  "3. Chatbot Slip Gaji On-Demand": "3. On-Demand Payslip Chatbot",
  "<strong>Kata Kunci Pemicu:</strong> Karyawan cukup mengirim kata kunci (misal \"slip gaji\") ke nomor WA perusahaan, maka slip gaji akan terkirim otomatis.": "<strong>Trigger Keyword:</strong> Employees simply send a keyword (e.g. \"payslip\") to the company WA number, and the payslip will be sent automatically.",
  "<strong>Pesan Balasan Sukses:</strong> Template pesan yang dikirim saat slip berhasil ditemukan dan dikirim ke karyawan.": "<strong>Success Reply Message:</strong> Message template sent when the payslip is successfully found and sent to the employee.",
  "<strong>Pesan Balasan Gagal:</strong> Template pesan jika gaji bulan tersebut belum dirilis oleh HRD.": "<strong>Failed Reply Message:</strong> Message template if the salary for that month has not been released by HRD.",
  
  "4. Simulator & Uji Coba": "4. Simulator & Testing",
  "<strong>Pratinjau Real-Time:</strong> Panel kanan menampilkan simulasi tampilan pesan WA persis seperti yang diterima karyawan, berubah otomatis saat Anda mengedit template.": "<strong>Real-Time Preview:</strong> The right panel shows a simulation of the WA message display exactly as received by the employee, changing automatically as you edit the template.",
  "<strong>Kirim Pesan Uji Coba:</strong> Pilih karyawan atau masukkan nomor WA manual, lalu klik tombol hijau untuk mengirim pesan percobaan (termasuk PDF simulasi) ke WhatsApp Anda sendiri.": "<strong>Send Test Message:</strong> Select an employee or enter a manual WA number, then click the green button to send a test message (including simulation PDF) to your own WhatsApp.",
  
  "5. Cara Mengirim Slip Gaji": "5. How to Send Payslips",
  "<strong>Blast Masal:</strong> Di tab <span class='fw-semibold text-dark'>Payroll</span>, klik tombol \"Blast WA Slip Masal\". Tersedia opsi <span class='fw-semibold text-primary'>Smart Blast</span> (default) yang otomatis melewati karyawan yang sudah menerima slip via chatbot.": "<strong>Mass Blast:</strong> In the <span class='fw-semibold text-dark'>Payroll</span> tab, click the \"Mass Blast WA Payslip\" button. <span class='fw-semibold text-primary'>Smart Blast</span> option is available (default) which automatically skips employees who have received slips via chatbot.",
  "<strong>Kirim Per-Karyawan:</strong> Di tab <span class='fw-semibold text-dark'>Payroll</span>, klik tombol <span class='badge bg-success-subtle text-success px-1 py-0' style='font-size: 10px;'><i class='fab fa-whatsapp'></i> Kirim WA</span> pada baris karyawan yang ingin dikirim ulang.": "<strong>Send Per Employee:</strong> In the <span class='fw-semibold text-dark'>Payroll</span> tab, click the <span class='badge bg-success-subtle text-success px-1 py-0' style='font-size: 10px;'><i class='fab fa-whatsapp'></i> Send WA</span> button on the employee row you want to resend.",
  "<strong>Simpan Pengaturan:</strong> Klik tombol biru \"Simpan Pengaturan HRD & Chatbot\" di bawah formulir untuk menyimpan semua perubahan template dan konfigurasi.": "<strong>Save Settings:</strong> Click the blue \"Save HRD & Chatbot Settings\" button below the form to save all template and configuration changes.",
  
  "Halaman ini adalah pusat kendali pengaturan HRD Anda. Semua konfigurasi di sini akan berpengaruh langsung pada perhitungan payroll, tampilan slip gaji PDF, dan cara sistem mengelola data karyawan.": "This page is the control center for your HRD settings. All configurations here will directly affect payroll calculations, PDF payslip appearance, and how the system manages employee data.",
  "1. Kelompok Gaji (Salary Groups)": "1. Salary Groups",
  "<strong>Template Gaji Standar:</strong> Buat kelompok gaji agar tidak perlu mengetik gaji pokok satu-satu untuk setiap karyawan.": "<strong>Standard Salary Template:</strong> Create salary groups so you don't need to type basic salaries one by one for each employee.",
  "<strong>Contoh:</strong> Kelompok \"Staff IT (Bulanan)\" dengan Gaji Pokok 5 Juta + Tunjangan Makan, atau \"Buruh Harian\" dengan upah 150rb/hari.": "<strong>Example:</strong> \"IT Staff (Monthly)\" group with a Basic Salary of 5 Million + Meal Allowance, or \"Daily Worker\" with a wage of 150k/day.",
  "<strong>Tunjangan Tetap:</strong> Setiap kelompok bisa memiliki beberapa komponen tunjangan (Makan, Transport, Jabatan, dll) yang otomatis ditambahkan ke slip gaji.": "<strong>Fixed Allowances:</strong> Each group can have multiple allowance components (Meal, Transport, Position, etc.) automatically added to the payslip.",
  
  "2. Pengaturan Identitas & Potongan": "2. Identity & Deduction Settings",
  "<strong>Tipe Kelembagaan:</strong> Pilih mode \"Perusahaan/Kantor\" atau \"Sekolah/Akademik\" — ini mengubah istilah di seluruh dasbor (Karyawan ↔ Siswa, dsb).": "<strong>Institution Type:</strong> Select \"Company/Office\" or \"School/Academic\" mode — this changes terms throughout the dashboard (Employee ↔ Student, etc).",
  "<strong>Istilah ID Karyawan:</strong> Sesuaikan sebutan ID (NIK, NIP, No. Badge) — akan tampil otomatis di tabel, slip PDF, dan laporan.": "<strong>Employee ID Term:</strong> Customize the ID term (NIK, NIP, Badge No.) — will automatically appear in tables, PDF slips, and reports.",
  "<strong>Potongan BPJS (%):</strong> Masukkan persentase iuran BPJS Kesehatan dan Ketenagakerjaan. Saat proses Payroll, potongan dihitung otomatis dari gaji pokok.": "<strong>BPJS Deductions (%):</strong> Enter health and employment BPJS contribution percentages. During Payroll processing, deductions are automatically calculated from the basic salary.",
  "<strong>PPh 21 Otomatis (TER):</strong> Jika diaktifkan, sistem akan menghitung pajak penghasilan menggunakan metode TER (Tarif Efektif Rata-rata) secara otomatis.": "<strong>Auto Tax PPh 21 (TER):</strong> If enabled, the system will calculate income tax automatically using the TER (Average Effective Rate) method.",
  
  "3. Desain Slip Gaji PDF": "3. PDF Payslip Design",
  "<strong>Kop Surat:</strong> Tulis kop surat perusahaan (alamat, telepon, dll) yang akan muncul di bagian atas dokumen PDF.": "<strong>Letterhead:</strong> Write the company letterhead (address, phone, etc.) that will appear at the top of the PDF document.",
  "<strong>Warna Tema:</strong> Pilih warna aksen untuk header dan garis pemisah di dokumen slip gaji (biru, hijau, merah, dll).": "<strong>Theme Color:</strong> Choose an accent color for headers and divider lines in the payslip document (blue, green, red, etc).",
  "<strong>Nama Penandatangan:</strong> Nama yang tercetak di bagian bawah slip sebagai pihak yang mengesahkan.": "<strong>Signatory Name:</strong> The name printed at the bottom of the slip as the authorizing party.",
  "<strong>Komponen yang Ditampilkan:</strong> Centang/hapus centang komponen mana saja yang ingin ditampilkan di slip (Lembur, Denda Telat, Bonus KPI, BPJS, dll).": "<strong>Displayed Components:</strong> Check/uncheck which components to display on the slip (Overtime, Late Fines, KPI Bonus, BPJS, etc).",
  "<strong>Nomor Dokumen & Prefix:</strong> Atur format penomoran otomatis untuk setiap slip gaji yang diterbitkan.": "<strong>Document Number & Prefix:</strong> Set the automatic numbering format for every issued payslip.",
  
  "4. Live Preview Slip Gaji PDF": "4. Live Preview PDF Payslip",
  "<strong>Pratinjau Real-Time:</strong> Panel kanan menampilkan simulasi dokumen slip gaji. Setiap perubahan yang Anda buat di panel kiri (warna, kop surat, komponen) langsung terlihat secara instan.": "<strong>Real-Time Preview:</strong> The right panel shows a simulation of the payslip document. Every change you make in the left panel (color, letterhead, components) is instantly visible.",
  "<strong>Struktur Profesional:</strong> Slip Gaji digenerate dengan standar lengkap: Kop Surat, Informasi Karyawan, Rincian Pendapatan, Rincian Potongan, dan <i>Take Home Pay</i>.": "<strong>Professional Structure:</strong> Payslips are generated with complete standards: Letterhead, Employee Information, Income Details, Deduction Details, and <i>Take Home Pay</i>.",
  
  "5. Menyimpan & Menerapkan": "5. Save & Apply",
  "<strong>Simpan Pengaturan HRD:</strong> Klik tombol biru untuk menyimpan semua perubahan ke database. Perubahan akan diterapkan ke seluruh slip gaji dan dokumen HRD yang digenerate setelah disimpan.": "<strong>Save HRD Settings:</strong> Click the blue button to save all changes to the database. Changes will be applied to all payslips and HRD documents generated after saving.",
  "<strong>Preview PDF:</strong> Klik tombol \"Preview PDF\" untuk melihat hasil cetakan slip gaji dalam format PDF sebenarnya sebelum dikirim ke karyawan.": "<strong>Preview PDF:</strong> Click the \"Preview PDF\" button to view the actual PDF format payslip printout before sending it to employees."
}

with open('lang/en.json', 'r', encoding='utf-8') as f:
    en_dict = json.load(f)

en_dict.update(new_translations)

with open('lang/en.json', 'w', encoding='utf-8') as f:
    json.dump(en_dict, f, indent=4, ensure_ascii=False)

print("en.json updated successfully!")
