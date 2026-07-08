const fs = require('fs');
let content = fs.readFileSync('resources/js/Pages/DataJelajah/Map.vue', 'utf8');

content = content.replace(
    '<span class="badge bg-soft-gold text-amber fs-6 shadow-sm">100 Saldo AI</span>',
    '<span class="badge bg-soft-gold text-amber fs-6 shadow-sm">${selectedRouteIds.value.length * 90} Saldo AI</span>'
);

fs.writeFileSync('resources/js/Pages/DataJelajah/Map.vue', content);
