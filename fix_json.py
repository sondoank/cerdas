import json

try:
    with open('lang/en.json', 'r') as f:
        # It's invalid json, so json.load will fail. Let's fix it manually.
        pass
except:
    pass

with open('lang/en.json', 'r') as f:
    content = f.read()

# Fix missing comma
content = content.replace('"Finalisasi & Simpan": "Finalize & Save"\n    "Detail Karyawan": "Employee Details",', '"Finalisasi & Simpan": "Finalize & Save",\n    "Detail Karyawan": "Employee Details"')

with open('lang/en.json', 'w') as f:
    f.write(content)
