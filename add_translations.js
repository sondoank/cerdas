const fs = require('fs');
const path = './lang/en.json';

const newTranslations = {
    "Pusat Bantuan Dashboard Absensi": "Attendance Dashboard Help Center",
    "Pelajari fungsi dari fitur-fitur pintar kami agar Anda bisa memaksimalkan sistem pemantauan kehadiran ini.": "Learn the functions of our smart features so you can maximize this attendance monitoring system.",
    "Halaman Dashboard Absensi ini dirancang sebagai \"Pusat Kendali Utama\" (Command Center) bagi Anda atau HRD untuk memantau kedisiplinan karyawan secara cepat, akurat, dan canggih. Di bagian paling atas, Anda selalu disajikan 3 Kotak Ringkasan Utama: Total Karyawan, Hadir Hari Ini, dan Terlambat. Ini untuk memberikan gambaran instan kondisi hari ini tanpa perlu mencari-cari data.": "This Attendance Dashboard page is designed as a \"Command Center\" for you or HR to monitor employee discipline quickly, accurately, and sophisticatedly. At the very top, you are always presented with 3 Main Summary Boxes: Total Employees, Present Today, and Late. This provides an instant overview of today's conditions without having to dig for data.",
    "Tab \"Aliran Absensi Live\"": "\"Live Attendance Feed\" Tab",
    "Ini adalah halaman untuk memantau pergerakan absen secara Real-Time (Langsung).": "This is the page to monitor attendance movements in Real-Time.",
    "Fungsi Utama:": "Main Function:",
    "Layaknya timeline media sosial, tabel ini akan terus memperbarui dirinya sendiri secara otomatis setiap kali ada karyawan yang melakukan \"Absen Masuk\" atau \"Absen Pulang\" dari mesin/HP mereka.": "Like a social media timeline, this table will continuously update itself automatically every time an employee performs a \"Clock In\" or \"Clock Out\" from their device/phone.",
    "Fitur Filter Tanggal:": "Date Filter Feature:",
    "Anda bisa dengan cepat melompat melihat data absensi hari ini, kemarin, 2 hari lalu, atau memilih tanggal spesifik dari kalender.": "You can quickly jump to view attendance data for today, yesterday, 2 days ago, or select a specific date from the calendar.",
    "Detail Data:": "Data Details:",
    "Anda bisa melihat dengan jelas siapa yang absen, jam berapa mereka masuk/pulang, apakah mereka lembur (overtime), dan di lokasi/mesin mana mereka melakukan absen.": "You can clearly see who is clocking, what time they clock in/out, whether they are working overtime, and at which location/machine they clocked.",
    "Tab \"Analitik & Heatmap\"": "\"Analytics & Heatmap\" Tab",
    "Ini adalah halaman analisis data untuk melihat pola kedisiplinan perusahaan secara visual, bukan sekadar angka mentah.": "This is a data analysis page to view the company's disciplinary patterns visually, not just raw numbers.",
    "Mengubah data absensi karyawan menjadi grafik visual yang sangat mudah dipahami dalam sekejap mata.": "Transforms employee attendance data into visual graphs that are very easy to understand at a glance.",
    "Grid Heatmap Jam Masuk:": "Clock In Time Heatmap Grid:",
    "Kotak-kotak berwarna ini menunjukkan \"Jam Sibuk\" kedatangan karyawan dalam seminggu terakhir. Semakin hijau warnanya, semakin banyak karyawan yang datang di jam tersebut. Warna merah menandakan titik di mana karyawan sering terlambat. Ini sangat berguna bagi HRD untuk melihat pola (\"Oh, ternyata hari Kamis banyak yang telat di jam 08:30\").": "These colored boxes show the \"Rush Hour\" of employee arrivals over the past week. The greener the color, the more employees arrive at that hour. Red indicates points where employees are frequently late. This is very useful for HR to see patterns (\"Oh, it turns out on Thursday many are late at 08:30\").",
    "Kehadiran per Departemen:": "Attendance per Department:",
    "Grafik batang di sebelah kanan menunjukkan persentase kedisiplinan tiap divisi/departemen (Misal: Marketing 96.8%, IT 94.2%). Anda bisa langsung tahu divisi mana yang paling rajin dan mana yang butuh teguran.": "The bar chart on the right shows the discipline percentage of each division/department (e.g., Marketing 96.8%, IT 94.2%). You can immediately know which division is the most diligent and which one needs a reprimand.",
    "Fitur Ekspor:": "Export Feature:",
    "Anda bisa mengunduh visualisasi ini ke dalam format PDF (untuk laporan cetak) atau Excel/CSV (untuk diolah datanya secara manual).": "You can download this visualization into PDF format (for printed reports) or Excel/CSV (to process the data manually).",
    "Tab \"Asisten Cerdas\"": "\"Smart Assistant\" Tab",
    "Ini adalah fitur eksklusif berbasis Kecerdasan Buatan (AI) yang bertindak sebagai \"Asisten HRD Pribadi\" Anda.": "This is an exclusive Artificial Intelligence (AI) based feature that acts as your \"Personal HR Assistant\".",
    "Daripada Anda mengecek data satu per satu secara manual untuk mencari siapa yang bermasalah, AI ini yang akan memikirkannya untuk Anda!": "Instead of you checking the data one by one manually to find who is problematic, this AI will think about it for you!",
    "Kemampuan Analisis:": "Analytical Capabilities:",
    "Saat Anda menekan tombol \"Jalankan Asisten Cerdas\", sistem AI akan membaca seluruh riwayat absensi perusahaan dan secara otomatis mencari pola keterlambatan yang tersembunyi, memberikan peringatan dini jika ada karyawan yang berisiko sering mangkir, serta memberikan rekomendasi jadwal yang lebih optimal.": "When you press the \"Run Smart Assistant\" button, the AI system will read the entire company's attendance history and automatically search for hidden tardiness patterns, provide early warnings if any employee is at risk of frequent absenteeism, and provide optimal schedule recommendations."
};

let rawData = fs.readFileSync(path, 'utf8');
let langData = JSON.parse(rawData);

let updated = false;
for (const [key, value] of Object.entries(newTranslations)) {
    if (!langData[key]) {
        langData[key] = value;
        updated = true;
    }
}

if (updated) {
    fs.writeFileSync(path, JSON.stringify(langData, null, 4));
    console.log("Translations successfully updated.");
} else {
    console.log("Translations already exist.");
}
