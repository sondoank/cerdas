import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/Pages/Index.vue'
with open(filepath, 'r') as f:
    content = f.read()

content = content.replace("<style scoped>", "<style>")

with open(filepath, 'w') as f:
    f.write(content)

print("Removed scoped to allow styling children")
