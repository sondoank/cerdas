import re

file_path = '/www/wwwroot/aiwhat.in/aiweb/resources/views/master-website.blade.php'
with open(file_path, 'r') as f:
    content = f.read()

pattern = re.compile(
    r'<div[^>]*class="icon-sphere\s+(bg-[a-zA-Z]+(?:-\d+)?/\d+\s+text-[a-zA-Z]+(?:-\d+)?)(?:\s+shadow-\[[^\]]+\])?(?:\s+ml-auto)?"[^>]*>\s*<i\s+class="([^"]+)"></i>\s*</div>\s*<h3\s+class="text-2xl font-black mb-3 leading-tight">(.*?)</h3>',
    re.DOTALL
)

def replacer(match):
    color_classes = match.group(1)
    icon_class = match.group(2)
    title = match.group(3)
    
    return f'''<h3 class="text-xl md:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-12 h-12 shrink-0 flex items-center justify-center rounded-2xl border border-white/10 {color_classes}">
                                    <i class="{icon_class} text-xl"></i>
                                </div>
                                <span class="pt-1.5">{title}</span>
                            </h3>'''

new_content = pattern.sub(replacer, content)

matches = len(pattern.findall(content))
print(f"Found {matches} matches.")

with open(file_path, 'w') as f:
    f.write(new_content)
