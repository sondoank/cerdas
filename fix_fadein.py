import glob

files = glob.glob('resources/views/blog-*.blade.php')
count = 0
for file_path in files:
    if file_path == 'resources/views/blog-index.blade.php':
        continue
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Remove fade-in from the header and content divs
    # Pattern 1: class="text-center mb-12 fade-in"
    new_content = content.replace('class="text-center mb-12 fade-in"', 'class="text-center mb-12"')
    # Pattern 2: class="prose prose-lg dark:prose-invert max-w-none fade-in"
    new_content = new_content.replace('class="prose prose-lg dark:prose-invert max-w-none fade-in"', 'class="prose prose-lg dark:prose-invert max-w-none"')
    
    if content != new_content:
        with open(file_path, 'w', encoding='utf-8') as f:
            f.write(new_content)
        count += 1

print(f"Fixed {count} blog files.")
