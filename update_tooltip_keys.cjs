const fs = require('fs');

const enKeys = {
  "Ringkasan statistik dan analitik data HRD": "Summary of statistics and HRD data analytics",
  "Pantau log kehadiran secara real-time": "Monitor real-time attendance logs",
  "Kelola data profil dan identitas anggota": "Manage member profile and identity data",
  "Atur shift dan pola waktu kerja staf": "Set shifts and staff work time patterns",
  "Sistem penggajian dan pembuatan slip gaji": "Payroll system and payslip generation",
  "Evaluasi kinerja dan pencapaian target": "Performance evaluation and target achievement",
  "Kelola mesin absensi biometrik & ADMS": "Manage biometric & ADMS attendance devices",
  "Desain format notifikasi pesan instan": "Design instant messaging notification formats",
  "Konfigurasi sistem, geofence, dan toleransi": "System configuration, geofence, and tolerance"
};

const idKeys = {
  "Ringkasan statistik dan analitik data HRD": "Ringkasan statistik dan analitik data HRD",
  "Pantau log kehadiran secara real-time": "Pantau log kehadiran secara real-time",
  "Kelola data profil dan identitas anggota": "Kelola data profil dan identitas anggota",
  "Atur shift dan pola waktu kerja staf": "Atur shift dan pola waktu kerja staf",
  "Sistem penggajian dan pembuatan slip gaji": "Sistem penggajian dan pembuatan slip gaji",
  "Evaluasi kinerja dan pencapaian target": "Evaluasi kinerja dan pencapaian target",
  "Kelola mesin absensi biometrik & ADMS": "Kelola mesin absensi biometrik & ADMS",
  "Desain format notifikasi pesan instan": "Desain format notifikasi pesan instan",
  "Konfigurasi sistem, geofence, dan toleransi": "Konfigurasi sistem, geofence, dan toleransi"
};

const enPath = './lang/en.json';
const idPath = './lang/id.json';

try {
  let enData = JSON.parse(fs.readFileSync(enPath, 'utf8'));
  let idData = JSON.parse(fs.readFileSync(idPath, 'utf8'));
  
  Object.assign(enData, enKeys);
  Object.assign(idData, idKeys);
  
  fs.writeFileSync(enPath, JSON.stringify(enData, null, 4));
  fs.writeFileSync(idPath, JSON.stringify(idData, null, 4));
  
  console.log('Tooltip keys updated successfully!');
} catch (e) {
  console.error('Error updating keys:', e);
}
