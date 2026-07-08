const fs = require('fs');
const path = require('path');

const dirs = [
    '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/Pages',
    '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/Pages/Components'
];

let extractedStrings = new Set();

function extractFromFile(filePath) {
    const content = fs.readFileSync(filePath, 'utf8');
    const regex = /__\(\s*(['"])(.*?)\1\s*\)/g;
    let match;
    while ((match = regex.exec(content)) !== null) {
        extractedStrings.add(match[2]);
    }
}

dirs.forEach(dir => {
    if (fs.existsSync(dir)) {
        fs.readdirSync(dir).forEach(file => {
            if (file.endsWith('.vue')) {
                extractFromFile(path.join(dir, file));
            }
        });
    }
});

const enJsonPath = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
const enJson = JSON.parse(fs.readFileSync(enJsonPath, 'utf8'));

let missing = {};
extractedStrings.forEach(str => {
    if (!enJson[str]) {
        missing[str] = "";
    }
});

fs.writeFileSync('/www/wwwroot/aiwhat.in/aiweb/missing-translations.json', JSON.stringify(missing, null, 4));
console.log(`Found ${Object.keys(missing).length} missing strings.`);
