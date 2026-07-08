import fs from 'fs';
const content = fs.readFileSync('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'utf-8');
const lines = content.split('\n');
const formContent = lines.slice(2496, 2693).join('\n'); // strictly inside the form
const numDivOpen = (formContent.match(/<div/g) || []).length;
const numDivClose = (formContent.match(/<\/div>/g) || []).length;
console.log("Open:", numDivOpen, "Close:", numDivClose);
