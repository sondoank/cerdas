import re

filepath = '/root/.gemini/antigravity-ide/brain/1083af54-ab59-48a3-85ff-6b4c2ea7cc43/task.md'
with open(filepath, 'r') as f:
    content = f.read()

content = content.replace('- `[ ]` Buat algoritma perhitungan Neraca (Asset, Liability, Equity).', '- `[x]` Buat algoritma perhitungan Neraca (Asset, Liability, Equity).')
content = content.replace('- `[ ]` Buat algoritma perhitungan Arus Kas.', '- `[x]` Buat algoritma perhitungan Arus Kas.')
content = content.replace('- `[ ]` Perbarui UI `AnalyticsReport.vue`.', '- `[x]` Perbarui UI `AnalyticsReport.vue`.')

with open(filepath, 'w') as f:
    f.write(content)

print("Updated task.md for phase 2")
