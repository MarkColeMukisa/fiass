const fs = require('fs');

let content = fs.readFileSync('c:/xampp/htdocs/FarmConnect/home.php', 'utf8');

const commentReplacements = [
    { pattern: /<!-- Product 1: Premium Vanilla -->/g, replacement: '<!-- Feature 1: Weather Alerts -->' },
    { pattern: /<!-- Product 2: Quality Cocoa -->/g, replacement: '<!-- Feature 2: Market Prices -->' },
    { pattern: /<!-- Product 3: Quality Maize -->/g, replacement: '<!-- Feature 3: Pest Advisories -->' },
    { pattern: /<!-- Product 4: Premium Coffee -->/g, replacement: '<!-- Feature 4: Best Practices -->' },
    { pattern: /<!-- Product 5: Coffee Beans -->/g, replacement: '<!-- Feature 5: Community Support -->' },
    { pattern: /<!-- Product 6: Cocoa Powder -->/g, replacement: '<!-- Feature 6: Technical Guidance -->' }
];

commentReplacements.forEach(rep => {
    content = content.replace(rep.pattern, rep.replacement);
});

fs.writeFileSync('c:/xampp/htdocs/FarmConnect/home.php', content, 'utf8');
console.log('Comments cleanup completed.');
