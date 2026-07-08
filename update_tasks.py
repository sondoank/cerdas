import re

filepath = '/root/.gemini/antigravity-ide/brain/1083af54-ab59-48a3-85ff-6b4c2ea7cc43/task.md'
with open(filepath, 'r') as f:
    content = f.read()

content = content.replace('- `[ ]` Update Model `FinanceAccount`', '- `[x]` Update Model `FinanceAccount`')
content = content.replace('- `[ ]` Buat Model `FinanceInvoice`', '- `[x]` Buat Model `FinanceInvoice`')
content = content.replace('- `[ ]` Buat Migrasi untuk `finance_invoices`', '- `[x]` Buat Migrasi untuk `finance_invoices`')
content = content.replace('- `[ ]` Jalankan `php artisan migrate`', '- `[x]` Jalankan `php artisan migrate`')
content = content.replace('- `[ ]` Rombak `Index.vue` menjadi *Tab-Based*', '- `[x]` Rombak `Index.vue` menjadi *Tab-Based*')
content = content.replace('- `[ ]` Buat komponen `Dashboard.vue`', '- `[x]` Buat komponen `Dashboard.vue` (Terintegrasi)')
content = content.replace('- `[ ]` Buat komponen `Invoices.vue`', '- `[x]` Buat komponen `Invoices.vue`')

with open(filepath, 'w') as f:
    f.write(content)

print("Updated tasks")
