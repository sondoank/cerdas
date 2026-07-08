import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/Pages/Index.vue'
with open(filepath, 'r') as f:
    content = f.read()

# 1. Add class to the main wrapper
content = content.replace('<div class="content container-fluid py-4">', '<div class="content container-fluid py-4 finance-theme-wrapper">')

# 2. Append style block at the end
style_block = """
<style scoped>
/* Signature Emerald & Gold Theme for Finance Module */
.finance-theme-wrapper .text-primary {
    color: #0f766e !important;
}
.finance-theme-wrapper .btn-primary {
    background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%) !important;
    color: #fcd34d !important;
    border: none !important;
    box-shadow: 0 4px 10px rgba(15, 118, 110, 0.3) !important;
}
.finance-theme-wrapper .btn-primary:hover {
    background: linear-gradient(135deg, #064e3b 0%, #022c22 100%) !important;
    color: #fcd34d !important;
    box-shadow: 0 6px 15px rgba(15, 118, 110, 0.4) !important;
    transform: translateY(-1px);
}
.finance-theme-wrapper .btn-outline-primary {
    border-color: #0f766e !important;
    color: #0f766e !important;
}
.finance-theme-wrapper .btn-outline-primary:hover {
    background: #0f766e !important;
    color: #fcd34d !important;
}
.finance-theme-wrapper .bg-primary {
    background-color: #0f766e !important;
}
.finance-theme-wrapper .bg-primary.bg-opacity-10 {
    background-color: rgba(15, 118, 110, 0.1) !important;
}
.finance-theme-wrapper .form-check-input:checked {
    background-color: #0f766e !important;
    border-color: #0f766e !important;
}
.finance-theme-wrapper .badge.bg-primary {
    background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%) !important;
    color: #fcd34d !important;
}
</style>
"""

if "<style scoped>" not in content:
    content = content + style_block

with open(filepath, 'w') as f:
    f.write(content)

print("Injected CSS wrapper and styles")
