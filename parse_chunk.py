import re

with open('chunk.txt', 'r') as f:
    chunk = f.read().split('\n')

stack = []
for line in chunk:
    if not line: continue
    parts = line.split(' ', 1)
    if len(parts) < 2: continue
    nr = parts[0]
    content = parts[1]
    
    if '<!--' in content and '-->' in content: continue
    
    open_divs = len(re.findall(r'<div[^>]*>', content))
    open_divs -= len(re.findall(r'<div[^>]*/>', content))
    close_divs = len(re.findall(r'</div>', content))
    
    for _ in range(open_divs): stack.append(nr)
    for _ in range(close_divs):
        if stack:
            openNr = stack.pop()
            if openNr in ['671', '674']:
                print(f"</div> at {nr} closes <div> from {openNr}")

