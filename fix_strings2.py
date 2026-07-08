import re

with open('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'r', encoding='utf-8') as f:
    content = f.read()

def replacer(match):
    inner = match.group(0)
    # Collapse newlines inside the {{ ... }} block
    inner_clean = re.sub(r'\s+', ' ', inner)
    return inner_clean

# Find all {{ ... }} blocks that contain __\( and span multiple lines
# We'll use a non-greedy match for {{.*?}}
new_content = re.sub(r'\{\{.*?\}\}', lambda m: replacer(m) if '\n' in m.group(0) else m.group(0), content, flags=re.DOTALL)

with open('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Done")
