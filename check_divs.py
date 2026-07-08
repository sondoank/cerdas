import re

with open('Modules/Attendance/Pages/Absensi.vue', 'r', encoding='utf-8') as f:
    content = f.read()

template_match = re.search(r'<template>(.*?)</template>', content, re.DOTALL)
if template_match:
    template_content = template_match.group(1)
    
    # Simple stack to track tags
    stack = []
    lines = template_content.split('\n')
    
    for i, line in enumerate(lines):
        # find all <div or </div
        tags = re.findall(r'<(div|/div)', line)
        for t in tags:
            if t == 'div':
                stack.append(('div', i+2))
            elif t == '/div':
                if stack:
                    stack.pop()
                else:
                    print(f"Extra </div found at line {i+2}")
    
    print(f"Remaining open divs: {len(stack)}")
    for tag in stack:
        print(f"Opened at line {tag[1]}")

