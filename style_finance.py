import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/Pages/Index.vue'
with open(filepath, 'r') as f:
    content = f.read()

# Replace Tab Bar Active Style (Premium Teal/Gold)
old_tab_active = "'background: linear-gradient(135deg, #3b82f6 0%, #10b981 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4); font-size: 13px;'"
new_tab_active = "'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;'"
content = content.replace(old_tab_active, new_tab_active)

# Replace Dashboard Card 1 (Kas - Platinum)
content = content.replace("background: linear-gradient(135deg, #10b981 0%, #059669 100%)", "background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); border: 1px solid rgba(255,255,255,0.1);")

# Replace Dashboard Card 2 (Pendapatan - Gold)
content = content.replace("background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)", "background: linear-gradient(135deg, #d97706 0%, #92400e 100%); border: 1px solid rgba(255,255,255,0.1);")

# Replace Dashboard Card 3 (Pengeluaran - Rose Gold/Dark Red)
content = content.replace("background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%)", "background: linear-gradient(135deg, #9f1239 0%, #4c0519 100%); border: 1px solid rgba(255,255,255,0.1);")

# Replace Dashboard Card 4 (Laba Rugi - Diamond/Deep Blue)
content = content.replace("background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%)", "background: linear-gradient(135deg, #1e3a8a 0%, #172554 100%); border: 1px solid rgba(255,255,255,0.1);")

# Replace Tab Bar Background to darker theme
content = content.replace("background: #1e293b; border-radius: 50px;", "background: #020617; border-radius: 50px; border: 1px solid #1e293b;")

with open(filepath, 'w') as f:
    f.write(content)

print("Styled Index.vue")
