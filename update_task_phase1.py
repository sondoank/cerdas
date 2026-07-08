import re

filepath = '/root/.gemini/antigravity-ide/brain/1083af54-ab59-48a3-85ff-6b4c2ea7cc43/task.md'
with open(filepath, 'r') as f:
    content = f.read()

content = content.replace('- `[ ]` Buat Migrasi untuk tabel `finance_invoice_payments`.', '- `[x]` Buat Migrasi untuk tabel `finance_invoice_payments`.')
content = content.replace('- `[ ]` Buat Model `FinanceInvoicePayment`.', '- `[x]` Buat Model `FinanceInvoicePayment`.')
content = content.replace('- `[ ]` Tambahkan fungsi `payPartial` dan `generatePdf` di `FinanceInvoiceController`.', '- `[x]` Tambahkan fungsi `payPartial` dan `generatePdf` di `FinanceInvoiceController`.')
content = content.replace('- `[ ]` Buat *Template Blade* untuk cetak PDF Invoice.', '- `[x]` Buat *Template Blade* untuk cetak PDF Invoice.')
content = content.replace('- `[ ]` Perbarui UI `InvoiceList.vue` (Form bayar parsial & tombol download PDF).', '- `[x]` Perbarui UI `InvoiceList.vue` (Form bayar parsial & tombol download PDF).')

with open(filepath, 'w') as f:
    f.write(content)

print("Updated task.md")
