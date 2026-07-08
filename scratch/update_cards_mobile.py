import re

file_path = '/www/wwwroot/aiwhat.in/aiweb/resources/views/master-website.blade.php'

with open(file_path, 'r') as f:
    content = f.read()

# Replace p-6 lg:p-8 with p-5 md:p-6 lg:p-8 (careful, some are already p-5 md:p-6 lg:p-8 from my previous edit)
content = re.sub(r'p-6 lg:p-8', 'p-5 md:p-6 lg:p-8', content)

# Replace text-xl md:text-2xl with text-lg md:text-xl lg:text-2xl
content = re.sub(r'text-xl md:text-2xl', 'text-lg md:text-xl lg:text-2xl', content)

# Replace w-12 h-12 shrink-0 with w-10 h-10 md:w-12 md:h-12 shrink-0
content = re.sub(r'w-12 h-12 shrink-0', 'w-10 h-10 md:w-12 md:h-12 shrink-0', content)

# Replace <i class="(.*?) text-xl"> inside icons with <i class="\1 text-lg md:text-xl">
# Actually, just replacing text-xl inside the div is easier, but might catch other text-xl
content = re.sub(r'<i class="([^"]*) text-xl">', r'<i class="\1 text-lg md:text-xl">', content)

# Replace h-[200px] with h-[160px] md:h-[200px] (careful to not double replace)
# Only replace h-[200px] if it's not preceded by md:
content = re.sub(r'(?<!md:)h-\[200px\]', 'h-[160px] md:h-[200px]', content)

# Replace text-xl font-bold for section headers with text-lg md:text-xl font-bold (but some are already replaced)
content = re.sub(r'text-xl font-bold text-white', 'text-lg md:text-xl font-bold text-white', content)
# Fix double replacements if any
content = re.sub(r'text-lg md:text-lg md:text-xl', 'text-lg md:text-xl', content)

with open(file_path, 'w') as f:
    f.write(content)

print("Updated mobile classes for cards.")
