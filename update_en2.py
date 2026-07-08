import json

new_translations = {
  "Pusat Bantuan Manajemen Karyawan": "Employee Management Help Center",
  "Pelajari fungsi dari fitur-fitur pintar kami agar Anda bisa memaksimalkan pengelolaan data pegawai.": "Learn the functions of our smart features so you can maximize employee data management.",

  "Halaman ini adalah pusat kendali (Control Center) untuk manajemen data kepegawaian. Berikut adalah rincian fungsionalitasnya dari atas ke bawah:": "This page is the Control Center for employee data management. Here are the details of its functionality from top to bottom:",
  
  "1. Menu Navigasi Utama (Tab Gelap di Atas)": "1. Main Navigation Menu (Dark Tab at Top)",
  "Menu ini memungkinkan Anda berpindah antar-fitur di dalam modul HRD. Tab yang menyala hijau toska (Karyawan) menandakan Anda sedang berada di halaman manajemen data pegawai.": "This menu allows you to switch between features in the HRD module. The highlighted cyan tab (Employees) indicates you are on the employee data management page.",
  "Dashboard HRD:": "HR Dashboard:",
  "Halaman ringkasan statistik (jumlah karyawan, kehadiran, dll).": "Statistical summary page (number of employees, attendance, etc).",
  "Payroll:": "Payroll:",
  "Modul untuk mengatur dan mencetak slip gaji karyawan.": "Module to manage and print employee payslips.",
  "KPI:": "KPI:",
  "Modul untuk mengatur Key Performance Indicator (Penilaian Kinerja).": "Module to manage Key Performance Indicators (Performance Assessment).",
  "Template:": "Template:",
  "Modul untuk mengelola template pesan atau template dokumen.": "Module to manage message templates or document templates.",
  "Pengaturan HRD:": "HRD Settings:",
  "Tempat mengatur master data (Jam kerja, Departemen, Shift, dll).": "Place to set up master data (Working hours, Departments, Shifts, etc).",
  
  "2. Baris Filter & Aksi (Pencarian & Tombol Tindakan)": "2. Filter & Action Row (Search & Action Buttons)",
  "Bagian putih di bawah tab navigasi adalah alat bantu untuk mencari dan menambah data.": "The white section below the navigation tab is a tool for searching and adding data.",
  "�� Cari Karyawan / Jabatan...:": "🔍 Search Employee / Position...:",
  "Kolom pencarian dinamis. Anda bisa mengetik nama karyawan atau jabatannya untuk mencari data secara spesifik dan cepat.": "Dynamic search column. You can type an employee's name or position to search for data specifically and quickly.",
  "Semua Departemen (Dropdown):": "All Departments (Dropdown):",
  "Filter untuk menyaring daftar karyawan agar sistem hanya menampilkan karyawan dari divisi/departemen tertentu saja (misal: hanya divisi IT).": "Filter to sort the employee list so the system only shows employees from specific divisions/departments (e.g. only IT division).",
  "[Upload Excel]:": "[Upload Excel]:",
  "Tombol ini akan membuka popup modal Import yang tadi kita kerjakan. Berfungsi untuk memasukkan puluhan/ratusan data karyawan sekaligus dari file excel.": "This button will open the Import modal popup we worked on earlier. Functions to input tens/hundreds of employee data at once from an excel file.",
  "Tambah Pegawai:": "Add Employee:",
  "Tombol hijau untuk menginput data karyawan baru secara manual satu-per-satu melalui form lengkap.": "Green button to manually input new employee data one by one through a complete form.",
  
  "3. Tabel Data Pegawai (Area Tengah)": "3. Employee Data Table (Center Area)",
  "Ini adalah tempat di mana seluruh data detail karyawan ditampilkan dalam baris dan kolom yang rapi.": "This is where all detailed employee data is displayed in neat rows and columns.",
  "Profil, Nama & NIP:": "Profile, Name & NIP:",
  "Menampilkan foto, nama lengkap, nomor induk pegawai (NIP/NIK), dan jabatan mereka saat ini.": "Displays photo, full name, employee identification number (NIP/NIK), and their current position.",
  "Departemen & Shift:": "Department & Shift:",
  "Menunjukkan ke dalam divisi mana karyawan ini bernaung, serta aturan jam kerja/shift yang berlaku untuknya.": "Shows which division this employee belongs to, as well as the working hours/shift rules that apply to them.",
  "Gaji & Status:": "Salary & Status:",
  "Menampilkan nominal gaji pokok dan status keaktifan karyawan (misal: badge hijau \"Active\").": "Displays the basic salary amount and employee active status (e.g. green \"Active\" badge).",
  "Gembok & Tombol Login As:": "Padlock & Login As Button:",
  "Jika ada ikon gembok terbuka, artinya karyawan tersebut sudah memiliki akun login (Email & Password). Tombol hijau dengan ikon panah (Login) memungkinkan Anda selaku admin untuk masuk ke akun mereka sementara waktu (untuk testing/ngecek).": "If there's an open padlock icon, it means the employee already has a login account (Email & Password). The green button with an arrow icon (Login) allows you as an admin to log into their account temporarily (for testing/checking).",
  "Tombol Aksi (Kanan):": "Action Buttons (Right):",
  "Di ujung kanan setiap baris, terdapat tombol biru (Mata/Detail).": "At the far right of each row, there is a blue button (Eye/Detail).",
  "Berfungsi untuk membuka halaman detail profil karyawan tersebut. Biasanya di dalamnya Anda bisa melihat histori absen harian, histori gaji, KPI personal, dan log aktivitasnya.": "Functions to open that employee's profile detail page. Usually, inside you can see daily attendance history, salary history, personal KPI, and activity logs.",
  
  "Pusat Bantuan Dashboard HRD": "HR Dashboard Help Center",
  "Panduan membaca metrik kehadiran dan aktivitas harian staf Anda.": "Guide to reading attendance metrics and your staff's daily activities.",
  
  "1. Baris Kartu Indikator Utama (Top Metric Cards)": "1. Top Metric Cards Row",
  "Di bagian paling atas, terdapat 4 kartu berwarna mencolok yang dirancang untuk memberikan informasi paling krusial secara instan dalam satu lirikan:": "At the very top, there are 4 strikingly colored cards designed to provide the most crucial information instantly at a glance:",
  "Menunjukkan total seluruh staf yang terdaftar di sistem.": "Shows the total number of staff registered in the system.",
  "Jika Anda memiliki mesin fisik (fingerprint/face recognition), indikator ini menunjukkan apakah mesin sedang 'Online' terhubung ke server atau 'Offline'.": "If you have physical machines (fingerprint/face recognition), this indicator shows whether the machine is 'Online' connected to the server or 'Offline'.",
  "Menampilkan jumlah kumulatif karyawan yang sudah berhasil melakukan klik absen masuk (Hadir) khusus pada hari ini.": "Displays the cumulative number of employees who have successfully clocked in (Present) specifically today.",
  "Menampilkan notifikasi sistem atau rekomendasi jika ada sesuatu yang perlu Anda perhatikan (misal: karyawan belum diset gajinya).": "Displays system notifications or recommendations if there is something you need to pay attention to (e.g. employees' salaries haven't been set).",
  
  "2. Tabel Aktivitas Absensi Terbaru (Real-Time Live Logs)": "2. Latest Attendance Activity Table (Real-Time Live Logs)",
  "Tabel ini adalah jantung dari Dashboard HRD, bertindak sebagai *\"Live Feed\"* yang terus memperbarui data setiap kali ada karyawan yang menekan tombol absen.": "This table is the heart of the HR Dashboard, acting as a *\"Live Feed\"* that continuously updates data every time an employee clocks in/out.",
  "Inisial & Profil:": "Initial & Profile:",
  "Ikon bulat berwarna-warni yang di-generate otomatis dari huruf pertama dan kedua nama karyawan. Berfungsi untuk mempercepat mata Anda mengenali siapa yang baru saja absen tanpa harus membaca namanya sampai selesai.": "Colorful circular icons automatically generated from the first and second letters of the employee's name. Serves to speed up your eyes recognizing who just clocked in without having to read their name fully.",
  "Nama & Divisi:": "Name & Division:",
  "Identitas lengkap staf beserta nama jabatannya (ditulis dalam cetak miring berwarna abu-abu).": "The complete identity of the staff along with their job title (written in gray italics).",
  "Absen Masuk:": "Clock In:",
  "Menampilkan jam saat karyawan melakukan *clock-in* (absen masuk). Angka yang diberi warna merah dan *badge* bertuliskan 'Telat' akan muncul secara otomatis jika staf datang melewati batas toleransi keterlambatan yang telah Anda atur.": "Displays the time the employee clocked in. Numbers highlighted in red and a 'Late' badge will automatically appear if the staff arrives past the tardiness tolerance limit you have set.",
  "Absen Pulang:": "Clock Out:",
  "Menampilkan jam saat karyawan melakukan *clock-out* (absen pulang).": "Displays the time the employee clocked out.",
  "Lokasi / Mesin:": "Location / Machine:",
  "Ini adalah kolom validasi. Jika absen melalui HP, akan tertulis 'GPS Mobile' dengan ikon pin lokasi. Jika absen melalui mesin di kantor, akan tertulis nama mesinnya beserta ikon sidik jari (fingerprint).": "This is a validation column. If clocking in via mobile, it will say 'GPS Mobile' with a location pin icon. If clocking in via an office machine, it will display the machine's name along with a fingerprint icon."
}

with open('lang/en.json', 'r', encoding='utf-8') as f:
    en_dict = json.load(f)

en_dict.update(new_translations)

with open('lang/en.json', 'w', encoding='utf-8') as f:
    json.dump(en_dict, f, indent=4, ensure_ascii=False)

print("en.json updated successfully (part 2)!")
