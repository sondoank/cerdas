import { parse } from '@vue/compiler-dom';
import fs from 'fs';
const content = fs.readFileSync('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'utf-8');
try {
    parse(content);
    console.log("SUCCESS!");
} catch (e) {
    console.error("ERROR:", e.message);
    console.error("Location:", e.loc);
}
