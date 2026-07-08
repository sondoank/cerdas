import glob
import re

files = glob.glob('resources/views/blog-*.blade.php')
for file_path in files:
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # We are looking for the broken output:
    # @section('og_image')
    # {{ url('/
    # @endsection }}/ai_images/aiwhat_aigenerator_1780180995029.png')
    
    pattern = r"@section\('og_image'\)\n\{\{\s*url\('/[\r\n]*@endsection\s*\}\}(.*?)'\)"
    
    def replacer(match):
        rest = match.group(1)
        return f"@section('og_image')\n{{{{ url('/') }}}}{rest}\n@endsection"
        
    new_content = re.sub(pattern, replacer, content, flags=re.MULTILINE)
    
    # Let's also check if there was another variation:
    # @section('og_image')\n{{ url('/\n@endsection' }}/...
    pattern2 = r"@section\('og_image'\)\s*\{\{\s*url\('/[\r\n]*@endsection\s*\}\}(.*?)'\)"
    new_content = re.sub(pattern2, replacer, new_content, flags=re.MULTILINE)
    
    # Let's also fix the ones that look like: @section('og_image', '{{ url('/') }}/...
    # That means they were somehow not matched by the first script if they had no single quotes? Wait, the first script matched up to the first single quote.
    # What if they still have the original: @section('og_image', '{{ url('/') }}/ai_images/...')
    # (Maybe because my regex didn't run on some?)
    # Let's just catch @section('og_image', '{{ url('/') }}/...')
    pattern3 = r"@section\('og_image',\s*'\{\{\s*url\('/'\)\s*\}\}(.*?)'\)"
    def replacer3(match):
        rest = match.group(1)
        return f"@section('og_image')\n{{{{ url('/') }}}}{rest}\n@endsection"
    new_content = re.sub(pattern3, replacer3, new_content)

    # Let's also do a naive replace: if we see @section('og_image')\n{{ url('/\n@endsection }}/
    # Just in case regex fails
    new_content = new_content.replace("@section('og_image')\n{{ url('/\n@endsection }}", "@section('og_image')\n{{ url('/') }}")
    # And then we need to remove the trailing ')
    # Actually, let's just do a simple string replace for the exact broken lines:
    lines = new_content.split('\n')
    for i in range(len(lines)):
        if "@endsection }}" in lines[i]:
            if "')\n" in lines[i] or lines[i].endswith("')"):
                lines[i] = lines[i].replace("@endsection }}", "{{ url('/') }}")
                lines[i] = lines[i][:-2] # strip ')
                lines[i] = lines[i] + "\n@endsection"
    new_content = '\n'.join(lines)
    
    if content != new_content:
        with open(file_path, 'w', encoding='utf-8') as f:
            f.write(new_content)
        print(f"Fixed {file_path}")

print("Done fixing quotes part 2.")
