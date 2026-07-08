const fs = require('fs');
const { execSync } = require('child_process');

const ziggyContent = fs.readFileSync('/www/wwwroot/aiwhat.in/aiweb/resources/js/ziggy.js', 'utf8');

// ziggy.js contains `const Ziggy = {...}; if (typeof window !== 'undefined' && typeof window.Ziggy !== 'undefined') ...`
// Let's execute the file content in a safe context to extract Ziggy object
let extractedZiggy = {};
try {
    const sandbox = { window: {} };
    const script = ziggyContent.replace('export { Ziggy };', '');
    const execute = new Function('window', script + '; return Ziggy;');
    extractedZiggy = execute(sandbox.window);
} catch (e) {
    console.error("Error parsing Ziggy:", e);
    process.exit(1);
}

if (!extractedZiggy || !extractedZiggy.routes) {
    console.error("No routes found in Ziggy");
    process.exit(1);
}

const ziggyRoutes = extractedZiggy.routes;

const artisanOutput = execSync('cd /www/wwwroot/aiwhat.in/aiweb && php artisan route:list --json').toString();
const currentRoutes = JSON.parse(artisanOutput);

const currentRouteNames = new Set(currentRoutes.filter(r => r.name).map(r => r.name));

console.log("Missing Routes:");
let missingCount = 0;

for (const [name, details] of Object.entries(ziggyRoutes)) {
    if (!currentRouteNames.has(name) && !name.startsWith('ignition.') && !name.startsWith('sanctum.')) {
        console.log(`- ${name} (${details.uri})`);
        missingCount++;
    }
}

if (missingCount === 0) {
    console.log("No missing routes found.");
} else {
    console.log(`\nTotal missing: ${missingCount}`);
}
