import os
import re

file_path = 'resources/views/master-website.blade.php'
layout_path = 'resources/views/layouts/master.blade.php'

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Find the start of the hero section
start_marker = "<!-- Hero Section: The Powerhouse Start -->"
end_marker = "<footer "

start_idx = content.find(start_marker)
end_idx = content.find(end_marker)

if start_idx != -1 and end_idx != -1:
    header = content[:start_idx]
    footer = content[end_idx:]
    body = content[start_idx:end_idx]

    # Create layouts directory if it doesn't exist
    os.makedirs('resources/views/layouts', exist_ok=True)

    # Write layout file
    with open(layout_path, 'w', encoding='utf-8') as f:
        f.write(header)
        f.write("@yield('content')\n\n    ")
        f.write(footer)

    # Write new master-website.blade.php
    with open(file_path, 'w', encoding='utf-8') as f:
        f.write("@extends('layouts.master')\n\n")
        f.write("@section('content')\n")
        f.write(body)
        f.write("@endsection\n")
    
    print("Layout extracted successfully!")
else:
    print("Could not find markers.")
