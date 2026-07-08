const fs = require('fs');
const path = require('path');

const dir = '/www/wwwroot/aiwhat.in/aiweb/Modules/Landingpage/Pages/TokoPintar/';
const files = ['Settings.vue', 'Dashboard.vue', 'Products.vue', 'Design.vue'];

files.forEach(file => {
    let content = fs.readFileSync(path.join(dir, file), 'utf8');
    
    // Replace padding classes
    content = content.replace(/\bp-4\b/g, 'p-3 p-md-4');
    content = content.replace(/\bpx-4\b/g, 'px-3 px-md-4');
    content = content.replace(/\bpt-4\b/g, 'pt-3 pt-md-4');
    
    // Replace margin classes
    content = content.replace(/\bmb-4\b/g, 'mb-3 mb-md-4');
    content = content.replace(/\bmt-4\b/g, 'mt-3 mt-md-4');
    
    // Replace gap classes
    content = content.replace(/\bg-4\b/g, 'g-3 g-md-4');
    
    fs.writeFileSync(path.join(dir, file), content, 'utf8');
    console.log(`Updated ${file}`);
});
