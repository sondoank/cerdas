import re

file_path = '/www/wwwroot/aiwhat.in/aiweb/resources/views/master-website.blade.php'

with open(file_path, 'r') as f:
    content = f.read()

# 1. Update flex direction
content = re.sub(r'class="flex flex-col md:flex-row h-full"', r'class="flex flex-col h-full"', content)

# 2. Update text container
content = re.sub(
    r'class="p-10 md:w-1/2 flex flex-col justify-center(?: text-[a-z]+)?"',
    r'class="p-6 lg:p-8 flex flex-col justify-start flex-grow"',
    content
)

# 3. Update image container
content = re.sub(
    r'class="md:w-1/2 relative min-h-\[\d+px\]"',
    r'class="w-full relative h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden"',
    content
)

# 4. Update image classes
# I need to match the original ones that didn't get updated.
# Original: class="absolute inset-0 w-full h-full object-cover grayscale-[0.3] group-hover:grayscale-0 transition-all duration-700"
content = re.sub(
    r'class="absolute inset-0 w-full h-full object-cover grayscale-\[0\.3\] group-hover:grayscale-0 transition-all duration-700"',
    r'class="absolute inset-0 w-full h-full object-cover object-top grayscale-[0.3] group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700"',
    content
)

# 5. Fix text-3xl to text-2xl
content = re.sub(
    r'<h3 class="text-3xl font-black mb-4">',
    r'<h3 class="text-2xl font-black mb-3 leading-tight">',
    content
)

# 6. Fix paragraph margin
content = re.sub(
    r'<p class="text-secondaryText text-sm leading-relaxed mb-8">',
    r'<p class="text-secondaryText text-sm leading-relaxed mb-6">',
    content
)

# 7. Add mt-auto to buttons if missing
# Let's find all explore links that don't have mt-auto pt-4
def add_mt_auto(match):
    class_attr = match.group(1)
    if 'mt-auto' not in class_attr:
        return f'{class_attr} mt-auto pt-4"'
    return match.group(0)

content = re.sub(r'(class="text-[^"]+ uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all[^"]*)"', add_mt_auto, content)


with open(file_path, 'w') as f:
    f.write(content)

print("Done")
