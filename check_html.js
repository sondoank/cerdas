const fs = require('fs');
const content = fs.readFileSync('/www/wwwroot/aiwhat.in/aiweb/resources/js/Pages/DataJelajah/Map.vue', 'utf8');
const templateMatch = content.match(/<template>([\s\S]*?)<\/template>/);
if (!templateMatch) { console.log('No template found'); process.exit(1); }
let html = templateMatch[1];
const lines = html.split('\n');
let stack = [];
let lineNum = 622; // approx start of <template>
const selfClosingTags = ['img', 'input', 'br', 'hr', 'meta', 'link', 'Head', 'RouteSummaryCard', 'RouteTimeline', 'VisitPanel'];
for (let i = 0; i < lines.length; i++) {
    const line = lines[i];
    const openTags = line.match(/<([a-zA-Z0-9-]+)(?![^>]*\/>)[^>]*>/g) || [];
    const closeTags = line.match(/<\/([a-zA-Z0-9-]+)>/g) || [];
    const selfCloseTags = line.match(/<([a-zA-Z0-9-]+)[^>]*\/>/g) || [];
    
    // We only care about div, span, form, button, p, h4, h5, h6, etc.
    // For simplicity, let's just count div.
    const divOpen = (line.match(/<div(\s|>)/g) || []).length;
    const divClose = (line.match(/<\/div>/g) || []).length;
    
    for(let d=0; d<divOpen; d++) stack.push(lineNum + i);
    for(let d=0; d<divClose; d++) {
        if(stack.length === 0) {
            console.log(`EXTRA </div> AT LINE ${lineNum + i}`);
        } else {
            stack.pop();
        }
    }
}
console.log('Unclosed <div> tags opened at lines:', stack);
