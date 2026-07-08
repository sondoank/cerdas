import re

with open('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'r') as f:
    content = f.read()

template = content.split('<template>')[1].split('</template>')[0]

lines = template.split('\n')
stack = []
for i, line in enumerate(lines):
    # simple heuristic: count <div and </div
    opens = len(re.findall(r'<div\b[^>]*>', line))
    closes = len(re.findall(r'</div\s*>', line))
    for _ in range(opens):
        stack.append(i + 1)
    for _ in range(closes):
        if stack:
            stack.pop()
        else:
            print(f"Extra closing div at line {i + 1}: {line}")

if stack:
    print(f"Unclosed divs opened at lines: {stack}")
else:
    print("Divs are perfectly balanced.")
