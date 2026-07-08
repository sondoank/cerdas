import { baseParse } from '@vue/compiler-core';
import fs from 'fs';
const content = fs.readFileSync('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'utf-8');
const lines = content.split('\n');

// we just want to find where the hierarchy breaks
let openTags = [];
const voidTags = new Set(["area","base","br","col","embed","hr","img","input","link","meta","param","source","track","wbr"]);

for (let i = 0; i < lines.length; i++) {
    let line = lines[i];
    // Very simple regex for tags (not perfect but enough for structure)
    let matches = line.matchAll(/<\/?([a-zA-Z0-9\-]+)[^>]*>/g);
    for (let match of matches) {
        let fullTag = match[0];
        let tagName = match[1].toLowerCase();
        
        if (fullTag.startsWith("</")) {
            if (!voidTags.has(tagName)) {
                if (openTags.length > 0 && openTags[openTags.length - 1].tag === tagName) {
                    openTags.pop();
                } else {
                    console.log(`Mismatched close: ${fullTag} at line ${i+1}. Expected </${openTags.length ? openTags[openTags.length-1].tag : 'nothing'}>`);
                }
            }
        } else {
            // start tag
            if (!voidTags.has(tagName) && !fullTag.endsWith("/>")) {
                openTags.push({ tag: tagName, line: i+1 });
            }
        }
    }
}
console.log("Remaining open tags:", openTags);
