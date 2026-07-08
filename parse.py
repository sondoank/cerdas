import re

with open('resources/js/Pages/DataJelajah/Map.vue', 'r') as f:
    html = f.read()

start = html.find('<template>')
end = html.rfind('</template>')
template = html[start+10:end]

lines = template.split('\n')
offset = html[:start+10].count('\n')

stack = []
for i, line in enumerate(lines):
    if '<!--' in line and '-->' in line:
        continue # ignore single-line comments roughly
    
    # find all opening and closing divs
    # This is a naive regex but good enough for this file
    open_divs = len(re.findall(r'<div[^>]*>', line))
    # discount self closing
    open_divs -= len(re.findall(r'<div[^>]*/>', line))
    
    close_divs = len(re.findall(r'</div>', line))
    
    if open_divs > 0 or close_divs > 0:
        for _ in range(open_divs):
            stack.append(offset + i + 1)
        for _ in range(close_divs):
            if stack:
                stack.pop()
            else:
                print(f"Extra closing </div> at line {offset + i + 1}")

print("Unclosed tags opened at lines:", stack)
