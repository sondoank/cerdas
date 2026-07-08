import re

file_path = '/www/wwwroot/aiwhat.in/aiweb/resources/views/master-website.blade.php'

with open(file_path, 'r') as f:
    content = f.read()

# 1. Update col-span-3 to col-span-2
content = re.sub(r'class="card-premium md:col-span-3', r'class="card-premium md:col-span-2', content)

# 2. Update flex-row to flex-col (only inside card-premium)
# We can just match the block structure
content = re.sub(r'<div class="flex flex-col md:flex-row h-full">', r'<div class="flex flex-col h-full">', content)

# 3. Update text container
content = re.sub(r'<div class="p-10 md:w-1/2 flex flex-col justify-center">', r'<div class="p-6 lg:p-8 flex flex-col justify-start flex-grow">', content)

# 4. Update title size (from text-3xl to text-xl or 2xl)
content = re.sub(r'<h3 class="text-3xl font-black mb-4">', r'<h3 class="text-2xl font-black mb-3 leading-tight">', content)

# 5. Update paragraph margin
content = re.sub(r'<p class="text-secondaryText text-sm leading-relaxed mb-8">', r'<p class="text-secondaryText text-sm leading-relaxed mb-6">', content)

# 6. Update image container
content = re.sub(r'<div class="md:w-1/2 relative min-h-\[300px\]">', r'<div class="w-full relative h-[240px] mt-auto border-t border-white/5">', content)

with open(file_path, 'w') as f:
    f.write(content)

print("Done")
