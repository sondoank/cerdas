const fs = require('fs');
const html = fs.readFileSync('resources/js/Pages/DataJelajah/Map.vue', 'utf8');

const tStart = html.indexOf('<template>');
const tEnd = html.lastIndexOf('</template>');
const templateStr = html.substring(tStart + 10, tEnd);

let lines = templateStr.split('\n');
let offset = html.substring(0, tStart + 10).split('\n').length - 1;
let indentLevel = 0;

for (let i = 0; i < lines.length; i++) {
    let line = lines[i].trim();
    if (line.startsWith('<!--')) continue;
    
    let openMatches = line.match(/<div[^>]*>/g) || [];
    let closeMatches = line.match(/<\/div>/g) || [];
    
    // Ignore self-closing divs if any
    let realOpen = 0;
    for (let match of openMatches) {
        if (!match.endsWith('/>')) realOpen++;
    }
    
    if (realOpen > 0 || closeMatches.length > 0) {
        console.log(`Line ${offset + i + 1}: +${realOpen} -${closeMatches.length} | ${line}`);
    }
}
