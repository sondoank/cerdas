const fs = require('fs');
const chunk = fs.readFileSync('chunk.txt', 'utf8').split('\n');

let stack = [];
for (let line of chunk) {
    if (!line) continue;
    let nr = line.split(' ')[0];
    let content = line.substring(nr.length + 1);
    
    if (content.includes('<!--')) continue;
    
    let opens = (content.match(/<div[^>]*>/g) || []).filter(m => !m.endsWith('/>')).length;
    let closes = (content.match(/<\/div>/g) || []).length;
    
    for(let i=0; i<opens; i++) stack.push(nr);
    for(let i=0; i<closes; i++) {
        let openNr = stack.pop();
        if (openNr === '628' || openNr === '629' || openNr === '642' || openNr === '669' || openNr === '670') {
            console.log(`</div> at ${nr} closes <div> from ${openNr}`);
        }
    }
}
