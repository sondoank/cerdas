import { baseParse } from '@vue/compiler-core';
import fs from 'fs';
const content = fs.readFileSync('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'utf-8');
const lines = content.split('\n');
const formContent = lines.slice(2495, 2694).join('\n'); // saveWATemplates form
try {
    const ast = baseParse(formContent, {
        onError(err) {
            console.log("Parse Error in Form:", err.message, "at", err.loc.start.line);
        }
    });
    console.log("Form parsing complete.");
} catch(e) {
    console.log("baseParse threw:", e);
}
