const fs = require('fs');
const html = fs.readFileSync('resources/js/Pages/DataJelajah/Map.vue', 'utf8');

const tStart = html.indexOf('<template>');
const tEnd = html.lastIndexOf('</template>');
const templateStr = html.substring(tStart + 10, tEnd);

// A proper HTML parser would be better, but we can do a simple stack trace using indexOf
let i = 0;
let stack = [];
let output = [];

// To get line numbers, let's map index to line
let lineStarts = [0];
for (let j = 0; j < html.length; j++) {
    if (html[j] === '\n') lineStarts.push(j + 1);
}

function getLine(index) {
    let offsetIndex = index + tStart + 10;
    for (let l = 0; l < lineStarts.length; l++) {
        if (l === lineStarts.length - 1 || lineStarts[l+1] > offsetIndex) {
            return l + 1;
        }
    }
    return -1;
}

while (i < templateStr.length) {
    let nextOpen = templateStr.indexOf('<div', i);
    let nextClose = templateStr.indexOf('</div', i);
    let nextComment = templateStr.indexOf('<!--', i);

    let next = [
        { type: 'open', idx: nextOpen },
        { type: 'close', idx: nextClose },
        { type: 'comment', idx: nextComment }
    ].filter(x => x.idx !== -1).sort((a, b) => a.idx - b.idx)[0];

    if (!next) break;

    if (next.type === 'comment') {
        let commentEnd = templateStr.indexOf('-->', next.idx);
        if (commentEnd === -1) break;
        i = commentEnd + 3;
    } else if (next.type === 'open') {
        // Check if self-closing
        let closeBracket = templateStr.indexOf('>', next.idx);
        if (templateStr[closeBracket - 1] === '/') {
            // Self closing
            i = closeBracket + 1;
        } else {
            stack.push({ idx: next.idx, line: getLine(next.idx) });
            i = closeBracket + 1;
        }
    } else if (next.type === 'close') {
        if (stack.length > 0) {
            let popped = stack.pop();
            let closeLine = getLine(next.idx);
            if (popped.line >= 600 || closeLine >= 600) {
               output.push(`</div> at ${closeLine} closes <div> from ${popped.line}`);
            }
        } else {
            let closeLine = getLine(next.idx);
            output.push(`EXTRA </div> at ${closeLine}`);
        }
        i = next.idx + 6;
    }
}

for (let item of stack) {
    output.push(`UNCLOSED <div> from ${item.line}`);
}

fs.writeFileSync('tags_trace.txt', output.join('\n'));
