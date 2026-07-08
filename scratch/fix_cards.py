import re

file_path = '/www/wwwroot/aiwhat.in/aiweb/resources/views/master-website.blade.php'

with open(file_path, 'r') as f:
    content = f.read()

# 1. Add mt-auto to the 'a' tags that have 'uppercase tracking-widest'
# Original: class="text-xs font-bold text-[color]-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all"
# Wait, some links might have different colors. We can just match the common classes.
content = re.sub(
    r'(class="text-xs font-bold [a-zA-Z0-9-\[\]]+ uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all)"',
    r'\1 mt-auto pt-4"',
    content
)

# 2. Update image container and image classes
# Original container: <div class="w-full relative h-[240px] mt-auto border-t border-white/5">
content = re.sub(
    r'<div class="w-full relative h-\[240px\] mt-auto border-t border-white/5">',
    r'<div class="w-full relative h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">',
    content
)

# Original img classes: class="absolute inset-0 w-full h-full object-cover grayscale-[0.3] group-hover:grayscale-0 transition-all duration-700"
content = re.sub(
    r'class="absolute inset-0 w-full h-full object-cover grayscale-\[0\.3\] group-hover:grayscale-0 transition-all duration-700"',
    r'class="absolute inset-0 w-full h-full object-cover object-top grayscale-[0.3] group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700"',
    content
)

with open(file_path, 'w') as f:
    f.write(content)

print("Done")
