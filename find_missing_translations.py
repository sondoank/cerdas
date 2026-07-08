import json
import re

with open('Modules/Attendance/Pages/Index.vue', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract all __("text") or __('text')
pattern = r"__\(\s*(['\"])(.*?)\1\s*\)"
matches = re.findall(pattern, content)
keys = [m[1] for m in matches]

with open('lang/en.json', 'r', encoding='utf-8') as f:
    en_dict = json.load(f)

missing = set()
for key in keys:
    if key not in en_dict:
        missing.add(key)

print(json.dumps(list(missing), indent=2))
