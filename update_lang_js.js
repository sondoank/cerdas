const fs = require('fs');

const keys = {
  "Pusat Bantuan Kelola HRD": "HR Management Help Center",
  "Pelajari cara mengoptimalkan seluruh fitur manajemen SDM di ekosistem ini.": "Learn how to optimize all HR management features in this ecosystem.",
  "Sembunyikan": "Hide",
  "Lihat Panduan": "View Guide",
  "Dashboard HRD": "HR Dashboard",
  "Ringkasan <i>(bird's-eye view)</i> jumlah staf, status koneksi ADMS, & rekapan presensi hari ini secara live.": "Summary (bird's-eye view) of staff count, ADMS connection status, & live attendance recapitulation for today.",
  "Daftar Staf (Karyawan)": "Staff List (Employees)",
  "Pusat data karyawan. Atur divisi, jabatan, pin mesin absen, hingga histori absensi individu.": "Employee data center. Manage divisions, positions, attendance machine pins, and individual attendance history.",
  "Atur Jadwal & Shift": "Manage Schedules & Shifts",
  "Atur pola kerja (Shift Pagi, Malam). Esensial agar sistem bisa mendeteksi telat secara presisi.": "Set work patterns (Morning Shift, Night Shift). Essential for the system to accurately detect late arrivals.",
  "Gaji & Payroll": "Salary & Payroll",
  "Hitung gaji otomatis berdasar kehadiran & denda telat. Hasilkan slip gaji digital dalam 1 klik.": "Calculate salary automatically based on attendance & late fines. Generate digital payslips in 1 click.",
  "KPI Karyawan": "Employee KPI",
  "Nilai performa staf tiap bulan. Sangat cocok digabungkan dengan insentif/bonus KPI di Payroll.": "Assess staff performance every month. Highly suitable to be combined with KPI incentives/bonuses in Payroll.",
  "Template & Pengaturan": "Templates & Settings",
  "Tentukan toleransi telat dan atur redaksi template Auto-WA (Notif Telat, Slip Gaji, dll).": "Set late tolerance and configure Auto-WA template wording (Late Notifications, Payslips, etc)."
};

function updateFile(file, newKeys) {
  if (fs.existsSync(file)) {
    let data = JSON.parse(fs.readFileSync(file, 'utf8'));
    for (let k in newKeys) {
      data[k] = newKeys[k];
    }
    fs.writeFileSync(file, JSON.stringify(data, null, 4));
    console.log('Updated ' + file);
  } else {
    console.log('Not found: ' + file);
  }
}

updateFile('resources/js/locales/en.json', keys);
updateFile('resources/locales/en.json', keys);

