#!/bin/bash
cd /www/wwwroot/aiwhat.in/aiweb/public/images/previews/
for file in *.png *.jpg; do
    if [ -f "$file" ]; then
        filename="${file%.*}"
        ffmpeg -y -i "$file" -qscale 50 "$filename.webp" 2>/dev/null
    fi
done
