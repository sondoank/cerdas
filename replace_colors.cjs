const fs = require('fs');

const files = [
    '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Absensi.vue',
    '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue'
];

let styleOverride = `
<style scoped>
/* Deep Terracotta Theme Overrides */
.btn-primary, .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}
.text-primary {
    color: #ea580c !important;
}
.bg-primary {
    background-color: #ea580c !important;
}
.btn-outline-primary {
    color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-primary:hover, .btn-outline-primary:active, .btn-outline-primary:focus {
    background-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}
.nav-pills .nav-link.active, .nav-pills .show > .nav-link {
    background-color: #ea580c !important;
}
/* Supervisor Header Icon */
.fas.fa-users-cog.text-primary {
    color: #ea580c !important;
}
/* SPV Add Button (Blue to Orange) */
.spv-add-btn {
    background: #ea580c !important;
    color: #ffffff !important;
    transition: all 0.3s ease;
}
.spv-add-btn:hover {
    background: #c2410c !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.3), 0 2px 4px -1px rgba(234, 88, 12, 0.1) !important;
    text-decoration: none !important;
}
/* Panduan Edukasi Banners (Green & Blue to Orange) */
.bg-success, .bg-info, .bg-blue-500, .bg-teal-500 {
    background-color: #ea580c !important;
}
.text-success, .text-info {
    color: #ea580c !important;
}
.btn-success, .btn-info {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-success {
    color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-success:hover {
    background-color: #ea580c !important;
    color: #fff !important;
}
/* Table headers in SPV */
.bg-indigo-50, .bg-blue-50, .bg-purple-50, .bg-slate-100 {
    background-color: #fff7ed !important;
}
</style>
`;

const replacements = [
    { from: /#4f46e5/gi, to: '#ea580c' }, 
    { from: /#6366f1/gi, to: '#f97316' }, 
    { from: /#3b82f6/gi, to: '#ea580c' }, // was #c2410c
    { from: /#818cf8/gi, to: '#fb923c' }, 
    { from: /#8b5cf6/gi, to: '#ea580c' }, 
    { from: /#e0e7ff/gi, to: '#ffedd5' }, 
    { from: /#eff6ff/gi, to: '#fff7ed' }, 
    { from: /#ede9fe/gi, to: '#ffedd5' }, 
    { from: /rgba\(79,\s*70,\s*229/gi, to: 'rgba(234, 88, 12' }, 
    { from: /rgba\(59,\s*130,\s*246/gi, to: 'rgba(234, 88, 12' }, 
    { from: /rgba\(99,\s*102,\s*241/gi, to: 'rgba(249, 115, 22' },
    { from: /rgba\(139,\s*92,\s*246/gi, to: 'rgba(234, 88, 12' },
    { from: /#10b981/gi, to: '#ea580c' }, // Emerald green to orange
    { from: /#06b6d4/gi, to: '#ea580c' }, // Cyan to orange
    { from: /#0ea5e9/gi, to: '#ea580c' }, // Light blue to orange
    { from: /#f8fafc/gi, to: '#fff7ed' } // slate 50 to orange 50
];

files.forEach(file => {
    if (fs.existsSync(file)) {
        let content = fs.readFileSync(file, 'utf8');

        // Apply hex replacements
        replacements.forEach(r => {
            content = content.replace(r.from, r.to);
        });

        // Add custom style override if not present
        if (!content.includes('/* Deep Terracotta Theme Overrides */')) {
            content += '\n' + styleOverride;
        }

        fs.writeFileSync(file, content);
        console.log(`Processed ${file}`);
    }
});
