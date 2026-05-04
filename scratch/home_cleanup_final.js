const fs = require('fs');

let content = fs.readFileSync('c:/xampp/htdocs/FarmConnect/home.php', 'utf8');

const finalReplacements = [
    { pattern: /Our products, from vanilla to coffee, meet stringent/g, replacement: 'Our advisories, from weather to pest control, meet stringent' },
    { pattern: /Coffee Distributor, Middle East, 2023/g, replacement: 'Farmer, Gomba District, 2024' },
    { pattern: /Agro’s top-grade maize and rice varieties meet our high standards\./g, replacement: 'FIASS’s top-grade advisories meet our farming standards.' },
    { pattern: /coffee and cocoa beans is outstanding/g, replacement: 'extension guidance is outstanding' },
    { pattern: /Their vanilla and maize are a hit with our customers\."/g, replacement: 'Their weather and pest alerts are a hit with our farmers."' },
    { pattern: /Their maize flour and beans are exceptional\."/g, replacement: 'Their information services are exceptional."' },
    // Alt tags
    { pattern: /alt="Vanilla"/g, replacement: 'alt="Weather Alerts"' },
    { pattern: /alt="Coffee"/g, replacement: 'alt="Market Prices"' },
    { pattern: /alt="Maize"/g, replacement: 'alt="Pest Advisories"' },
    { pattern: /alt="Cocoa"/g, replacement: 'alt="Best Practices"' },
    { pattern: /alt="Rice"/g, replacement: 'alt="Community Support"' },
    { pattern: /alt="Premium Coffee Products"/g, replacement: 'alt="Market Information"' },
    { pattern: /alt="High-Quality Coffee Beans"/g, replacement: 'alt="Agro-Inputs"' },
    { pattern: /alt="Premium Cocoa Powder"/g, replacement: 'alt="Climate Smart Farming"' },
    { pattern: /alt="Premium Vanilla Products"/g, replacement: 'alt="Weather Forecasts"' },
    { pattern: /alt="Quality Cocoa Beans"/g, replacement: 'alt="Pest Management"' },
    { pattern: /alt="Quality Maize Products"/g, replacement: 'alt="Livestock Care"' },
    // One more Agro mention caught in grep
    { pattern: /Agro’s/g, replacement: 'FIASS’s' }
];

finalReplacements.forEach(rep => {
    content = content.replace(rep.pattern, rep.replacement);
});

fs.writeFileSync('c:/xampp/htdocs/FarmConnect/home.php', content, 'utf8');
console.log('Final home.php cleanup completed.');
