import re

file_path = 'resources/views/layouts/master.blade.php'
with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace href="#comparison" with href="{{ url('/') }}#comparison"
# Only if it's not already {{ url('/') }}#comparison
content = re.sub(r'href="#comparison"', 'href="{{ url(\'/\') }}#comparison"', content)

# Replace href="#how-it-works" with href="{{ url('/') }}#how-it-works"
content = re.sub(r'href="#how-it-works"', 'href="{{ url(\'/\') }}#how-it-works"', content)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Navbar links fixed.")
