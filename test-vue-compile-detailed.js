import { parse } from '@vue/compiler-sfc';
import fs from 'fs';
const content = fs.readFileSync('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'utf-8');
const { descriptor, errors } = parse(content);
if (errors.length) {
    errors.forEach(e => {
        console.error("ERROR:", e.message, "at line", e.loc?.start?.line, "col", e.loc?.start?.column);
    });
} else {
    console.log("SUCCESS");
}

// Let's use @vue/compiler-core to parse and intercept the error
import { baseParse } from '@vue/compiler-core';
try {
    const ast = baseParse(descriptor.template.content, {
        onError(err) {
            console.log("Parse Error:", err.message, "at", err.loc.start.line);
        }
    });
} catch(e) {
    console.log("baseParse threw:", e);
}
