const fs = require('fs');
const file = '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Absensi.vue';
let content = fs.readFileSync(file, 'utf8');
let original = content;

// Fix missing flex-shrink-0
content = content.replace(/class="rounded-circle d-flex align-items-center justify-content-center"(\s*style="width:\s*(?:40|48)px;\s*height:\s*(?:40|48)px;\s*background:\s*#[a-zA-Z0-9]+;")/g, 
        'class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"$1');

// Fix dark background wrappers that were using p-4
content = content.replace(/class="d-flex justify-content-between align-items-center p-4"(.*?style="background:\s*#(?:111827|1e293b).*?")/g, 
        'class="d-flex flex-row justify-content-between align-items-center p-3 p-md-4 gap-2 gap-md-3"$1');

// Fix unstyled h5 in these sections
content = content.replace(/<h5 class="fw-bold mb-1">\{\{\s*__\('Panduan Lengkap Halaman (.*?)\'\)\s*\}\}<\/h5>/g,
        `<h5 class="fw-bold mb-1 text-white" style="font-size: 15px;">
            <span class="d-none d-md-inline">{{ __('Panduan Lengkap Halaman $1') }}</span>
            <span class="d-inline d-md-none">{{ __('$1') }}</span>
         </h5>`);

if (original !== content) {
    fs.writeFileSync(file, content);
    console.log(`Updated: ${file}`);
} else {
    console.log(`No changes made`);
}
