const fs = require('fs');

const files = [
    'c:/xampp/htdocs/FarmConnect/home.php',
    'c:/xampp/htdocs/FarmConnect/about.php',
    'c:/xampp/htdocs/FarmConnect/contact.php'
];

files.forEach(file => {
    if (fs.existsSync(file)) {
        let content = fs.readFileSync(file, 'utf8');

        // 1. Remove WhatsApp CSS block
        // It's between /* WhatsApp Button Styles */ and </style>
        const cssRegex = /\/\* WhatsApp Button Styles \*\/[\s\S]*?<\/style>/;
        content = content.replace(cssRegex, '</style>');

        // 2. Remove Circular Text Styles block if it exists separately
        const circCssRegex = /\/\* Circular Text Styles \*\/[\s\S]*?<\/style>/;
        content = content.replace(circCssRegex, '</style>');

        // 3. Remove WhatsApp Button HTML block
        // From <!-- WhatsApp Button --> to its closing </div>
        // Since it has nested divs, we need a better regex or search for the specific structure
        const htmlRegex = /<!-- WhatsApp Button -->[\s\S]*?<div class="whatsapp-button">[\s\S]*?<\/div>\s*<\/div>\s*<\/div>\s*<\/div>/;
        // The structure is:
        // <div class="whatsapp-button">
        //   <a>...</a>
        //   <span>...</span>
        //   <div class="circular-text-container">
        //     <div class="circular-text">
        //       <span>...</span>
        //     </div>
        //   </div>
        // </div>
        
        // Let's use a simpler approach: replace the whole block
        const startTag = '<!-- WhatsApp Button -->';
        const endTag = '</div>\n    </div>\n    </div>'; // This is tricky due to formatting
        
        // Let's find the start and then the matching closing div for .whatsapp-button
        let startIndex = content.indexOf('<div class="whatsapp-button">');
        if (startIndex !== -1) {
            let endIndex = content.indexOf('</div>', startIndex); // <a> closing
            endIndex = content.indexOf('</div>', endIndex + 1); // .circular-text closing
            endIndex = content.indexOf('</div>', endIndex + 1); // .circular-text-container closing
            endIndex = content.indexOf('</div>', endIndex + 1); // .whatsapp-button closing
            
            if (endIndex !== -1) {
                const fullBlockStart = content.lastIndexOf('<!-- WhatsApp Button -->', startIndex);
                const actualStart = fullBlockStart !== -1 ? fullBlockStart : startIndex;
                content = content.substring(0, actualStart) + '<?php include \'whatsapp.php\'; ?>' + content.substring(endIndex + 6);
            }
        }

        fs.writeFileSync(file, content, 'utf8');
        console.log(`Updated ${file}`);
    }
});
