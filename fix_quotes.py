import glob
import re

files = glob.glob('resources/views/blog-*.blade.php')
for file_path in files:
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # We are looking for @section('og_image', '...')
    # and we want to replace it with:
    # @section('og_image')
    # ...
    # @endsection
    
    def replacer(match):
        val = match.group(1)
        return f"@section('og_image')\n{val}\n@endsection"
        
    new_content = re.sub(r"@section\('og_image',\s*'(.*?)'\)", replacer, content)
    
    if content != new_content:
        with open(file_path, 'w', encoding='utf-8') as f:
            f.write(new_content)
        print(f"Fixed {file_path}")

print("Done fixing quotes.")
