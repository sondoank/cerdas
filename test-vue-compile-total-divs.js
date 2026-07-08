import fs from 'fs';
const content = fs.readFileSync('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'utf-8');
const numDivOpen = (content.match(/<div(\s|>)/g) || []).length;
const numDivClose = (content.match(/<\/div>/g) || []).length;
console.log("Total Open:", numDivOpen, "Total Close:", numDivClose);
