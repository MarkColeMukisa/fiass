const fs = require('fs');
const path = require('path');

function checkHtml(filepath) {
    const missing = [];
    const content = fs.readFileSync(filepath, 'utf8');
    const regex = /(?:src|href)=['"]([^'"]+)['"]/ig;
    let match;
    
    while ((match = regex.exec(content)) !== null) {
        let link = decodeURIComponent(match[1]);
        if (link.startsWith('data:') || link.startsWith('#') || link.startsWith('mailto:') || link.startsWith('tel:')) {
            continue;
        }
        if (link.startsWith('http://') || link.startsWith('https://') || link.startsWith('//')) {
            continue;
        }
        
        link = link.split('?')[0].split('#')[0];
        if (!link) continue;
        
        const baseDir = path.dirname(filepath);
        const target = path.join(baseDir, link);
        
        if (!fs.existsSync(target)) {
            missing.push(link);
        }
    }
    return missing;
}

['home', 'about', 'contact'].forEach(page => {
    const htmlFile = `${page}/Elimani Agro Trading Co. Limited.htm`;
    const missing = checkHtml(htmlFile);
    console.log(`Missing in ${page}: ${Array.from(new Set(missing)).join(', ')}`);
});
