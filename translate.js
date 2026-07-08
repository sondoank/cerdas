const fs = require('fs');
const path = require('path');

const dirs = [
    '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/Pages',
    '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/Pages/Components'
];

function isIndonesian(text) {
    const txt = text.trim();
    if (!txt) return false;
    // skip purely numbers or symbols
    if (/^[\d\s\.,\-\+\*\/%]+$/.test(txt)) return false;
    // skip Vue variables
    if (txt.includes('{{') || txt.includes('}}')) return false;
    // skip pure HTML entities
    if (/^&[a-zA-Z]+;$/.test(txt)) return false;
    // skip short strings that are just one letter
    if (txt.length <= 1) return false;
    // skip specific known non-translatable
    if (['IDR', 'USD', 'EUR', 'SGD', 'MYR', 'JPY', 'GBP'].includes(txt)) return false;
    return true;
}

function processTemplate(html) {
    // 1. Find text between > and <
    html = html.replace(/>([^<]+)</g, (match, text) => {
        const trimmed = text.trim();
        if (isIndonesian(trimmed)) {
            // we must be careful with spacing
            return match.replace(trimmed, `{{ __('${trimmed.replace(/'/g, "\\'")}') }}`);
        }
        return match;
    });

    // 2. Find placeholder="Text"
    html = html.replace(/([ \t]+)placeholder="([^"]+)"/g, (match, spaces, text) => {
        if (isIndonesian(text)) {
            return `${spaces}:placeholder="__('${text.replace(/'/g, "\\'")}')"`;
        }
        return match;
    });

    // 3. Find title="Text"
    html = html.replace(/([ \t]+)title="([^"]+)"/g, (match, spaces, text) => {
        if (isIndonesian(text)) {
            return `${spaces}:title="__('${text.replace(/'/g, "\\'")}')"`;
        }
        return match;
    });

    return html;
}

function processScript(script) {
    // Basic Swal.fire string wrapping
    // We want to replace title: 'Text' -> title: window.__ ? window.__('Text') : 'Text'
    // Let's just find specific Swal fields
    const fields = ['title', 'text', 'html', 'confirmButtonText'];
    for (const field of fields) {
        const regex = new RegExp(`(${field}:\\s*)(['"])(.*?)\\2`, 'g');
        script = script.replace(regex, (match, prefix, quote, text) => {
            if (isIndonesian(text) && !text.includes('window.__')) {
                return `${prefix}window.__ ? window.__(${quote}${text}${quote}) : ${quote}${text}${quote}`;
            }
            return match;
        });
    }
    
    // Replace text inside $page.props.flash ... or general Swal error messages
    return script;
}

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    
    // Split into template, script, style
    const templateMatch = content.match(/<template>([\s\S]*?)<\/template>/);
    if (templateMatch) {
        const newTemplate = processTemplate(templateMatch[1]);
        content = content.replace(templateMatch[1], newTemplate);
    }
    
    const scriptMatch = content.match(/<script([^>]*)>([\s\S]*?)<\/script>/);
    if (scriptMatch) {
        const newScript = processScript(scriptMatch[2]);
        content = content.replace(scriptMatch[2], newScript);
    }
    
    fs.writeFileSync(filePath, content, 'utf8');
    console.log('Processed', filePath);
}

dirs.forEach(dir => {
    if (fs.existsSync(dir)) {
        const files = fs.readdirSync(dir);
        files.forEach(file => {
            if (file.endsWith('.vue')) {
                processFile(path.join(dir, file));
            }
        });
    }
});
