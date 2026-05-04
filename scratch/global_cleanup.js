const fs = require('fs');
const path = require('path');

const files = [
    'c:/xampp/htdocs/FarmConnect/home.php',
    'c:/xampp/htdocs/FarmConnect/about.php',
    'c:/xampp/htdocs/FarmConnect/contact.php',
    'c:/xampp/htdocs/FarmConnect/header.php',
    'c:/xampp/htdocs/FarmConnect/footer.php'
];

const replacements = [
    { pattern: /Elimani Agro Trading Co\. Limited/gi, replacement: 'Farmers Information & Advisory Support System (FIASS)' },
    { pattern: /Elimani Agro Trading Co\./gi, replacement: 'FIASS' },
    { pattern: /Elimani Agro Trading/gi, replacement: 'FIASS' },
    { pattern: /Elimani Agro/gi, replacement: 'FIASS' },
    { pattern: /ElimaniAgroTrading/gi, replacement: 'FIASS_Gomba' },
    { pattern: /ElimaniAgro/gi, replacement: 'FIASS_Gomba' },
    { pattern: /elimaniagro\.com/gi, replacement: 'fiass.ug' },
    { pattern: /elimaniagrotradingco@gmail\.com/gi, replacement: 'info@fiass.ug' },
    { pattern: /Hello%20Elimani%20Agro%20Trading/gi, replacement: 'Hello%20FIASS' }
];

files.forEach(file => {
    if (fs.existsSync(file)) {
        let content = fs.readFileSync(file, 'utf8');
        replacements.forEach(rep => {
            content = content.replace(rep.pattern, rep.replacement);
        });
        fs.writeFileSync(file, content, 'utf8');
        console.log(`Updated ${file}`);
    }
});
