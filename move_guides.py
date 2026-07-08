import re

with open('/www/wwwroot/aiwhat.in/aiweb/Modules/Asset/Pages/Index.vue', 'r') as f:
    content = f.read()

def move_block(content, start_marker, end_marker, target_vif_end_regex):
    # Extract the block
    start_idx = content.find(start_marker)
    if start_idx == -1:
        return content
    end_idx = content.find(end_marker, start_idx)
    if end_idx == -1:
        return content
    
    # We need to find the exact end of the block. The block is a row mb-4 div.
    # It ends with '            </div>\n' right before the end_marker.
    block = content[start_idx:end_idx]
    
    # Remove it from original position
    content = content[:start_idx] + content[end_idx:]
    
    # Find the end of the v-if
    match = re.search(target_vif_end_regex, content)
    if not match:
        return content
        
    insert_idx = match.start()
    
    # Add mt-4 to the block to give it margin top since it's at the bottom now
    block = block.replace('class="row mb-4"', 'class="row mt-4 mb-4"')
    
    # Insert at the end
    content = content[:insert_idx] + block + content[insert_idx:]
    return content

content = move_block(
    content,
    "            <!-- Edukasi & Panduan Manajemen Aset -->\n",
    "            <!-- Table -->\n",
    r"            </div>\n\n            </div>\n            \n            <div v-if=\"props\.tab === 'assignment'\""
)

content = move_block(
    content,
    "            <!-- Edukasi & Panduan Serah Terima -->\n",
    "                <div class=\"card border-0 shadow-sm rounded-4\">\n                    <div class=\"card-body p-4\">\n                        <h5 class=\"fw-bold mb-3\" style=\"color: #0073bc;\">{{ __('Riwayat Serah Terima Aset') }}</h5>\n",
    r"            </div>\n            \n            <div v-if=\"props\.tab === 'maintenance'\""
)

content = move_block(
    content,
    "            <!-- Edukasi & Panduan Perawatan (Servis) -->\n",
    "                <div class=\"card border-0 shadow-sm rounded-4\">\n                    <div class=\"card-body p-4\">\n                        <h5 class=\"fw-bold mb-3\" style=\"color: #0073bc;\">{{ __('Riwayat Perawatan & Servis') }}</h5>\n",
    r"            </div>\n            \n            <div v-if=\"props\.tab === 'settings'\""
)

content = move_block(
    content,
    "            <!-- Edukasi & Panduan Pengaturan -->\n",
    "                <div class=\"card border-0 shadow-sm rounded-4\">\n                    <div class=\"card-body p-4\">\n                        <h5 class=\"fw-bold mb-3\" style=\"color: #0073bc;\">{{ __('Pengaturan Manajemen Aset') }}</h5>\n",
    r"            </div>\n\n\n        </div>\n    </div>\n\n    <!-- Modal Form -->"
)

with open('/www/wwwroot/aiwhat.in/aiweb/Modules/Asset/Pages/Index.vue', 'w') as f:
    f.write(content)
