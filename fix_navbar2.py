import re

file_path = 'resources/views/layouts/master.blade.php'
with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

content = content.replace("{{ url('/') }}#comparison", "{{ url('/') }}/#comparison")
content = content.replace("{{ url('/') }}#how-it-works", "{{ url('/') }}/#how-it-works")

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Navbar links fixed part 2.")
