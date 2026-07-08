const fs = require('fs');
let content = fs.readFileSync('resources/js/Pages/DataJelajah/Map.vue', 'utf8');

// Remove </div> at line 685
let lines = content.split('\n');
if (lines[684].trim() === '</div>' && lines[685].includes('<!-- Ordered List')) {
    lines.splice(684, 1);
    console.log('Removed extra </div>');
} else {
    console.log('Line 685 is not </div>, it is:', lines[684]);
}

// Add </div> before '<!-- Riwayat Sesi Tab View -->' (which is around line 783-784)
let historyIndex = lines.findIndex(l => l.includes('<!-- Riwayat Sesi Tab View -->'));
if (historyIndex !== -1) {
    lines.splice(historyIndex, 0, '                        </div>');
    console.log('Added </div> before Riwayat Sesi at line', historyIndex + 1);
}

fs.writeFileSync('resources/js/Pages/DataJelajah/Map.vue', lines.join('\n'));
