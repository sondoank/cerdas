import { parse } from '@vue/compiler-sfc';
import fs from 'fs';
const content = fs.readFileSync('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'utf-8');
const { descriptor, errors } = parse(content);

const walk = (node, depth = 0) => {
    if (!node.children) return;
    node.children.forEach(c => {
        if (c.type === 1) { // ELEMENT
            if (c.isSelfClosing) return;
            // Check if this element is implicitly closed or unclosed
            if (c.loc.source && !c.loc.source.endsWith('</' + c.tag + '>')) {
                console.log("Unclosed or malformed tag:", c.tag, "at line", c.loc.start.line);
            }
            walk(c, depth + 1);
        }
    });
};

if (descriptor.template) {
    walk(descriptor.template.ast);
}
