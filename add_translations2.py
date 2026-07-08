import json

file_path = 'lang/en.json'

with open(file_path, 'r', encoding='utf-8') as f:
    data = json.load(f)

translations = {
    "Berfungsi untuk memunculkan pop-up Detail Karyawan. Di dalamnya Anda bisa melihat rincian Data Pribadi (seperti NIK, NPWP, Kelamin, Alamat) dan Data Kepegawaian (seperti NIP, Nomor HP, Kontak Darurat, Tanggal Bergabung, dan Akhir Kontrak) secara lengkap.": "Functions to open the Employee Detail pop-up. Inside you can see full details of Personal Data (such as NIK, NPWP, Gender, Address) and Employment Data (such as Employee ID, Phone, Emergency Contact, Joined Date, and Contract End Date) without opening a new page."
}

for k, v in translations.items():
    if k not in data:
        data[k] = v

with open(file_path, 'w', encoding='utf-8') as f:
    json.dump(data, f, ensure_ascii=False, indent=4)

