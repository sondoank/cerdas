const fs = require('fs');
const https = require('https');

const missingPath = '/www/wwwroot/aiwhat.in/aiweb/missing-translations.json';
const enPath = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
const idPath = '/www/wwwroot/aiwhat.in/aiweb/lang/id.json';

const missing = JSON.parse(fs.readFileSync(missingPath, 'utf8'));
const enJson = JSON.parse(fs.readFileSync(enPath, 'utf8'));
const idJson = fs.existsSync(idPath) ? JSON.parse(fs.readFileSync(idPath, 'utf8')) : {};

const keys = Object.keys(missing);

function translateText(text) {
    return new Promise((resolve, reject) => {
        const url = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=id&tl=en&dt=t&q=${encodeURIComponent(text)}`;
        const req = https.get(url, { timeout: 10000 }, (res) => {
            let data = '';
            res.on('data', chunk => data += chunk);
            res.on('end', () => {
                try {
                    const parsed = JSON.parse(data);
                    let translated = '';
                    if (parsed && parsed[0]) {
                        parsed[0].forEach(part => {
                            if (part[0]) translated += part[0];
                        });
                    }
                    resolve(translated || text);
                } catch (e) {
                    resolve(text);
                }
            });
        });
        req.on('error', (e) => resolve(text));
        req.on('timeout', () => { req.destroy(); resolve(text); });
    });
}

async function processTranslations() {
    let count = 0;
    let translated = 0;
    let skipped = 0;
    for (const key of keys) {
        count++;
        // Skip if already translated (non-empty value, and value != key meaning it's not just identity)
        if (enJson[key] && enJson[key].length > 0) {
            skipped++;
            // Still ensure id.json has the key
            if (!idJson[key]) idJson[key] = key;
            continue;
        }
        
        const result = await translateText(key);
        enJson[key] = result;
        if (!idJson[key]) idJson[key] = key;
        translated++;
        console.log(`[${count}/${keys.length}] ${key} -> ${result}`);
        
        // Save every 50 translations
        if (translated % 50 === 0) {
            fs.writeFileSync(enPath, JSON.stringify(enJson, null, 4));
            fs.writeFileSync(idPath, JSON.stringify(idJson, null, 4));
            console.log(`--- Saved progress (${translated} translated, ${skipped} skipped) ---`);
        }
        
        await new Promise(r => setTimeout(r, 80));
    }

    fs.writeFileSync(enPath, JSON.stringify(enJson, null, 4));
    fs.writeFileSync(idPath, JSON.stringify(idJson, null, 4));
    console.log(`\nDone! Translated: ${translated}, Skipped: ${skipped}, Total: ${keys.length}`);
}

processTranslations();
