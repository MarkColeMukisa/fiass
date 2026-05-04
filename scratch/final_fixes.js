const fs = require('fs');

let content = fs.readFileSync('c:/xampp/htdocs/FarmConnect/home.php', 'utf8');

const finalFixes = [
    // Why Choose FIASS features
    { pattern: /<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Premium Quality<\/h3>/g, replacement: '<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Localized Advisories</h3>' },
    { pattern: /Our advisories, from weather to pest control, meet stringent\n                        international standards, ensuring exceptional quality for your\n                        business\./g, replacement: 'Our advisories, from weather to pest control, meet localized needs in Gomba District, ensuring exceptional support for your farming activities.' },
    
    { pattern: /<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Sustainable Sourcing<\/h3>/g, replacement: '<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Sustainability Focus</h3>' },
    { pattern: /We partner with local farmers to source products\n                        responsibly, promoting eco-friendly practices and community growth\./g, replacement: 'We partner with local stakeholders to promote sustainable farming, eco-friendly practices and long-term community growth.' },

    { pattern: /<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Global Reach<\/h3>/g, replacement: '<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">District-Wide Coverage</h3>' },
    { pattern: /Our efficient export process delivers high-quality\n                        products to markets worldwide, ensuring reliability and trust\./g, replacement: 'Our efficient information network delivers high-quality advisories to farmers across the district, ensuring reliability and trust.' },

    { pattern: /<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Rigorous Quality Control<\/h3>/g, replacement: '<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Verified Information</h3>' },
    { pattern: /Every product undergoes strict quality checks to guarantee consistency and excellence in every\n                        shipment\./g, replacement: 'Every advisory undergoes strict verification to guarantee consistency and excellence in the information we provide.' },

    { pattern: /<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Customer-Centric Approach<\/h3>/g, replacement: '<h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Farmer-Centric Approach</h3>' },
    { pattern: /We prioritize your needs, offering tailored solutions and exceptional support to build lasting\n                        partnerships\./g, replacement: 'We prioritize farmer needs, offering tailored solutions and exceptional support to build lasting agricultural success.' },

    // Testimonial Labels
    { pattern: /Food Importer, Europe, 2024/g, replacement: 'Planting Expert, Gomba, 2024' },
    { pattern: /Grain Trader, South America, 2022/g, replacement: 'Extension Officer, Gomba, 2024' },
    { pattern: /Beverage Manufacturer, Asia, 2023/g, replacement: 'Agricultural Researcher, MUBS, 2024' },
    { pattern: /Retail Supplier, North America, 2024/g, replacement: 'Local Farmer, Gomba District, 2024' },
    { pattern: /Agricultural Buyer, Africa, 2022/g, replacement: 'Community Leader, Gomba, 2024' },

    // CTA Button
    { pattern: /Explore Partnership Opportunities/g, replacement: 'Get Advisory Support' }
];

finalFixes.forEach(rep => {
    content = content.split(rep.pattern).join(rep.replacement);
});

fs.writeFileSync('c:/xampp/htdocs/FarmConnect/home.php', content, 'utf8');
console.log('Final fixes applied.');
