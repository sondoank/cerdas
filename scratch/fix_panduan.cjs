const fs = require('fs');
const path = require('path');

function walkDir(dir, callback) {
    fs.readdirSync(dir).forEach(f => {
        let dirPath = path.join(dir, f);
        let isDirectory = fs.statSync(dirPath).isDirectory();
        isDirectory ? walkDir(dirPath, callback) : callback(path.join(dir, f));
    });
}

walkDir('/www/wwwroot/aiwhat.in/aiweb/Modules', (file) => {
    if (!file.endsWith('.vue')) return;
    
    let content = fs.readFileSync(file, 'utf8');
    let original = content;

    // 1. Fix the dark wrapper to be flex-row always, making it compact
    content = content.replace(/class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center p-3 p-md-4 gap-3"(.*?style="background:\s*#(?:111827|1e293b).*?")/g, 
        'class="d-flex flex-row justify-content-between align-items-center p-3 p-md-4 gap-2 gap-md-3"$1');

    // 2. Fix the h5 text readability (add text-white)
    content = content.replace(/<h5 class="fw-bold mb-1"\s+style="font-size:\s*15px;"(.*?)>/g, 
        '<h5 class="fw-bold mb-1 text-white" style="font-size: 15px;"$1>');

    // 3. Fix the button to only show text on desktop, and only icon on mobile. 
    const btnRegex = /<button\s+@click="(show[a-zA-Z]+Guide)\s*=\s*!\1"[^>]*class="([^"]*?btn[^"]*?)"\s+style="([^"]*?)"\s*>([\s\S]*?)<\/button>/g;
    
    content = content.replace(btnRegex, (match, model, className, style, inner) => {
        if (inner.includes('Sembunyikan') || inner.includes('Lihat Panduan')) {
            let newClass = className.replace(/\bw-100\b/g, '').replace(/\bw-md-auto\b/g, '').trim();
            if (!newClass.includes('px-2')) newClass = newClass.replace(/px-3/, 'px-2 px-md-3');
            
            const newInner = `
                            <span class="d-none d-md-inline">{{ ${model} ? __('Sembunyikan') : __('Tampilkan') }}</span>
                            <i :class="${model} ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ms-0 ms-md-1"></i>
                        `;
            return `<button @click="${model} = !${model}" class="${newClass}" style="${style}">${newInner}</button>`;
        }
        return match;
    });

    if (original !== content) {
        fs.writeFileSync(file, content);
        console.log(`Updated: ${file}`);
    }
});
