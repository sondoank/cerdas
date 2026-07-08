const fs = require('fs');

const files = [
    '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Absensi.vue',
    '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue'
];

const replacements = [
    // Purples and Violets
    { from: /#6d28d9/gi, to: '#c2410c' }, // purple-700 -> orange-700
    { from: /#7c3aed/gi, to: '#ea580c' }, // violet-600 -> orange-600
    { from: /#a855f7/gi, to: '#f97316' }, // purple-500 -> orange-500
    { from: /#a5b4fc/gi, to: '#fed7aa' }, // indigo-300 -> orange-300
    { from: /#c7d2fe/gi, to: '#ffedd5' }, // indigo-200 -> orange-200
    { from: /#c4b5fd/gi, to: '#fed7aa' }, // violet-300 -> orange-300
    { from: /#e9d5ff/gi, to: '#ffedd5' }, // purple-200 -> orange-200
    { from: /#7e22ce/gi, to: '#c2410c' }, // purple-700 -> orange-700
    { from: /#faf5ff/gi, to: '#fff7ed' }, // purple-50 -> orange-50
    { from: /#fdf4ff/gi, to: '#fff7ed' }, // fuchsia-50 -> orange-50
    
    // Blues
    { from: /#2563eb/gi, to: '#ea580c' }, // blue-600 -> orange-600
    { from: /#1d4ed8/gi, to: '#c2410c' }, // blue-700 -> orange-700
    { from: /#dbeafe/gi, to: '#ffedd5' }, // blue-100 -> orange-100
    { from: /#93c5fd/gi, to: '#fdba74' }, // blue-300 -> orange-300
    { from: /#60a5fa/gi, to: '#fb923c' }, // blue-400 -> orange-400
    { from: /#1e40af/gi, to: '#9a3412' }, // blue-800 -> orange-800
    { from: /#bfdbfe/gi, to: '#fed7aa' }, // blue-200 -> orange-200
    { from: /#1e3a8a/gi, to: '#7c2d12' }, // blue-900 -> orange-900
    
    // Greens (only for buttons that should be main theme)
    // Actually user specifically complained about "unduh excel" and "panduan"
    { from: /#059669/gi, to: '#c2410c' }, // emerald-600 to orange-700
    { from: /#10b981/gi, to: '#ea580c' }, // emerald-500 to orange-600
    { from: /#047857/gi, to: '#c2410c' }, // emerald-700 to orange-700
    { from: /#34d399/gi, to: '#fb923c' }, // emerald-400 to orange-400
    { from: /#16a34a/gi, to: '#ea580c' }, // green-600 to orange-600
    { from: /#22c55e/gi, to: '#f97316' }, // green-500 to orange-500
    
    // Tailwind text and bg classes (simple replaces)
    { from: /text-primary/g, to: 'text-orange-600' },
    { from: /btn-primary/g, to: 'btn-danger' },
    { from: /btn-outline-primary/g, to: 'btn-outline-danger' },
    { from: /text-indigo-600/g, to: 'text-orange-600' },
    { from: /text-purple-600/g, to: 'text-orange-600' },
    { from: /bg-indigo-50/g, to: 'bg-orange-50' },
    { from: /bg-indigo-100/g, to: 'bg-orange-100' },
    { from: /bg-indigo-600/g, to: 'bg-orange-600' },
    { from: /bg-purple-50/g, to: 'bg-orange-50' },
    { from: /bg-blue-50/g, to: 'bg-orange-50' },
    { from: /text-success/g, to: 'text-orange-600' },
    { from: /bg-success/g, to: 'bg-orange-600' },
    { from: /text-info/g, to: 'text-orange-600' },
    { from: /bg-info/g, to: 'bg-orange-600' },
    { from: /text-purple/g, to: 'text-orange-600' },
];

files.forEach(file => {
    if (fs.existsSync(file)) {
        let content = fs.readFileSync(file, 'utf8');

        // Apply replacements
        replacements.forEach(r => {
            content = content.replace(r.from, r.to);
        });

        // Ensure button outlines use orange
        let styleOverride2 = `
<style scoped>
/* Deep Terracotta Theme Buttons */
.btn-danger, .btn-danger:hover, .btn-danger:focus, .btn-danger:active {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}
.btn-outline-danger {
    color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-danger:hover, .btn-outline-danger:active, .btn-outline-danger:focus {
    background-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}
.text-orange-600 {
    color: #ea580c !important;
}
</style>
`;
        if (!content.includes('/* Deep Terracotta Theme Buttons */')) {
            content += '\n' + styleOverride2;
        }

        fs.writeFileSync(file, content);
        console.log(`Processed ${file}`);
    }
});
