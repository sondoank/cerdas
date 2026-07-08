import re

filepath = '/root/.gemini/antigravity-ide/brain/1083af54-ab59-48a3-85ff-6b4c2ea7cc43/task.md'
with open(filepath, 'r') as f:
    content = f.read()

content = content.replace('- `[ ]` Integrasi *Payroll* (HRD) ke Keuangan', '- `[x]` Integrasi *Payroll* (HRD) ke Keuangan')
content = content.replace('- `[ ]` Integrasi Penjualan (POS Kasir) ke Keuangan', '- `[x]` Integrasi Penjualan (POS Kasir) ke Keuangan')
content = content.replace('- `[ ]` *Build frontend*', '- `[x]` *Build frontend*')

with open(filepath, 'w') as f:
    f.write(content)

print("Updated tasks")
