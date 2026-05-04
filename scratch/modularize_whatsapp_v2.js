const fs = require('fs');

const files = [
    'c:/xampp/htdocs/FarmConnect/home.php',
    'c:/xampp/htdocs/FarmConnect/about.php',
    'c:/xampp/htdocs/FarmConnect/contact.php'
];

files.forEach(file => {
    if (fs.existsSync(file)) {
        let content = fs.readFileSync(file, 'utf8');

        // Remove CSS
        content = content.replace(/\/\* WhatsApp Button Styles \*\/[\s\S]*?<\/style>/, '</style>');
        content = content.replace(/\/\* Circular Text Styles \*\/[\s\S]*?<\/style>/, '</style>');

        // Remove HTML
        // This regex looks for the comment and then the div with class whatsapp-button and all its contents until the final closing div.
        // It uses a non-greedy match but since it's nested we need to be careful.
        // However, in this specific codebase, the whatsapp-button is usually at the bottom alone.
        const htmlRegex = /<!-- WhatsApp Button -->[\s\S]*?<div class="whatsapp-button">[\s\S]*?<\/div>\s*<\/div>\s*<\/div>\s*<\/div>/;
        
        // Let's use a more reliable way: replace by searching for the start and the known contents
        const blockStart = content.indexOf('<!-- WhatsApp Button -->');
        if (blockStart !== -1) {
            const blockEnd = content.indexOf('</div>', content.indexOf('circular-text', blockStart)) + 24; // Approximation
            // Actually, let's just find the next <script tag after the button
            const scriptStart = content.indexOf('<script', blockStart);
            if (scriptStart !== -1) {
                content = content.substring(0, blockStart) + "<?php include 'whatsapp.php'; ?>\n\n    " + content.substring(scriptStart);
            }
        }

        fs.writeFileSync(file, content, 'utf8');
        console.log(`Modularized ${file}`);
    }
});
