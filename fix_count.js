const fs = require('fs');
const html = fs.readFileSync('resources/js/Pages/DataJelajah/Map.vue', 'utf8');
const lines = html.split('\n');
let depth = 0;
for(let i=697; i<=745; i++) {
  const line = lines[i];
  let opens = (line.match(/<div/g) || []).length;
  let closes = (line.match(/<\/div>/g) || []).length;
  depth += opens - closes;
  console.log(`${i+1}: ${line.trim()} (depth: ${depth})`);
}
