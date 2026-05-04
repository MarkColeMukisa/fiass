const fs = require('fs');

let fileContent = fs.readFileSync('c:/xampp/htdocs/FarmConnect/home.php', 'utf8');

// 1. Title
fileContent = fileContent.replace(
    '<title>Elimani Agro Trading Co. Limited</title>',
    '<title>Farmers Information & Advisory Support System (FIASS)</title>'
);

// 2. Hero Section
fileContent = fileContent.replace(
    /Premium Agricultural Products from Uganda to the World/g,
    'Your Trusted Agricultural Information & Advisory Platform for Gomba District'
);
fileContent = fileContent.replace(
    /We source and export the finest quality vanilla, coffee, cocoa, and grains, empowering local farmers while delivering excellence globally\./g,
    'Connecting farmers, extension workers, and district agricultural officers with real-time information, advisory content, and peer knowledge sharing.'
);
fileContent = fileContent.replace(
    />Explore Our Products</g,
    '>Get Started<'
);

// 3. Mission/Intro Blurb
// Old: "Your trusted partner in delivering premium agricultural products from Uganda to global markets, with a commitment to quality, sustainability, and community empowerment."
fileContent = fileContent.replace(
    /Your trusted partner in delivering premium\s*agricultural products from Uganda to global markets, with a commitment\s*to quality, sustainability, and community empowerment\./g,
    'FIASS is a centralized web-based platform built for farmers in Gomba District. We deliver timely weather updates, market prices, pest alerts, and technical guidance — empowering every farmer to make informed decisions and improve productivity.'
);
// Also the heading above it: "Welcome to Elimani Agro" -> "Welcome to FIASS"
fileContent = fileContent.replace(
    />Welcome to Elimani Agro</g,
    '>Welcome to FIASS<'
);


// 4. Feature/Service Cards (Vanilla -> Weather Alerts, etc.)
// Card 1: Vanilla Beans -> Weather Alerts
fileContent = fileContent.replace(
    /<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Vanilla Beans<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-6">[\s\S]*?<\/p>/g,
    '<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Weather Alerts</h3>\n                                <p class="text-gray-600 font-body mb-6">Real-time weather forecasts and climate advisories to help farmers plan their activities.</p>'
);

// Card 2: Coffee Beans -> Market Prices
fileContent = fileContent.replace(
    /<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Coffee Beans<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-6">[\s\S]*?<\/p>/g,
    '<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Market Prices</h3>\n                                <p class="text-gray-600 font-body mb-6">Up-to-date commodity prices to help farmers sell produce at the right time and right price.</p>'
);

// Card 3: Maize -> Pest & Disease Advisories
fileContent = fileContent.replace(
    /<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Premium Maize<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-6">[\s\S]*?<\/p>/g,
    '<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Pest & Disease Advisories</h3>\n                                <p class="text-gray-600 font-body mb-6">Timely alerts on pest outbreaks and disease control strategies from extension officers.</p>'
);

// Card 4: Cocoa Beans -> Farming Best Practices
fileContent = fileContent.replace(
    /<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Cocoa Beans<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-6">[\s\S]*?<\/p>/g,
    '<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Farming Best Practices</h3>\n                                <p class="text-gray-600 font-body mb-6">Expert-curated and peer-shared guidance on improved farming techniques for Gomba District.</p>'
);

// Card 5: Kidney Beans -> Peer Knowledge Sharing (or something else? prompt didn't say. I'll make it "Community Forums")
fileContent = fileContent.replace(
    /<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Kidney Beans<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-6">[\s\S]*?<\/p>/g,
    '<h3 class="text-2xl font-bold text-gray-900 font-heading mb-3">Community Forums</h3>\n                                <p class="text-gray-600 font-body mb-6">Connect with fellow farmers and extension workers to share experiences and solutions.</p>'
);

// We need to change "Premium Products" section heading to "Our Services"
fileContent = fileContent.replace(
    /<h2 class="text-4xl md:text-6xl font-extrabold text-gray-900 font-heading mb-6 tracking-tight">\s*Our Premium Products\s*<\/h2>/g,
    '<h2 class="text-4xl md:text-6xl font-extrabold text-gray-900 font-heading mb-6 tracking-tight">\n                    Our Key Features\n                </h2>'
);
fileContent = fileContent.replace(
    />Discover our diverse range of high-quality agricultural exports, meticulously sourced to meet global standards\.</g,
    '>Discover our comprehensive advisory features designed to empower farmers in Gomba District.<'
);

// 5. Process/How It Works Section
fileContent = fileContent.replace(
    />How We Work</g,
    '>How FIASS Works<'
);
fileContent = fileContent.replace(
    /<h2 class="text-4xl md:text-6xl font-extrabold text-gray-900 font-heading mb-6 tracking-tight">\s*Our Process\s*<\/h2>/g,
    '<h2 class="text-4xl md:text-6xl font-extrabold text-gray-900 font-heading mb-6 tracking-tight">\n                    Our Process\n                </h2>'
);
fileContent = fileContent.replace(
    /From local farms to international markets, our seamless process ensures quality at every step\./g,
    'Connecting stakeholders seamlessly to ensure reliable information flow across the district.'
);

// Step 1: Sourcing -> Registration
fileContent = fileContent.replace(
    /<h3 class="text-2xl font-bold text-gray-900 font-heading mb-4">1\. Sustainable Sourcing<\/h3>\s*<p class="text-gray-600 font-body leading-relaxed text-lg">\s*We partner with local farmers, ensuring ethical practices and fair trade principles are maintained\.\s*<\/p>/g,
    '<h3 class="text-2xl font-bold text-gray-900 font-heading mb-4">1. Farmers & Extension Workers Register</h3>\n                            <p class="text-gray-600 font-body leading-relaxed text-lg">\n                                Users register on the platform to join the digital community of Gomba District farmers and experts.\n                            </p>'
);

// Step 2: Quality Control -> Advisories
fileContent = fileContent.replace(
    /<h3 class="text-2xl font-bold text-gray-900 font-heading mb-4">2\. Quality Control<\/h3>\s*<p class="text-gray-600 font-body leading-relaxed text-lg">\s*Every product undergoes rigorous testing and grading to meet strict international standards\.\s*<\/p>/g,
    '<h3 class="text-2xl font-bold text-gray-900 font-heading mb-4">2. Extension Officers Post Advisories & Updates</h3>\n                            <p class="text-gray-600 font-body leading-relaxed text-lg">\n                                District agricultural officers broadcast timely alerts, weather updates, and market prices.\n                            </p>'
);

// Step 3: Export -> Access
fileContent = fileContent.replace(
    /<h3 class="text-2xl font-bold text-gray-900 font-heading mb-4">3\. Global Export<\/h3>\s*<p class="text-gray-600 font-body leading-relaxed text-lg">\s*We manage efficient logistics and shipping, ensuring timely delivery to our partners worldwide\.\s*<\/p>/g,
    '<h3 class="text-2xl font-bold text-gray-900 font-heading mb-4">3. Farmers Access Information via Web or Mobile</h3>\n                            <p class="text-gray-600 font-body leading-relaxed text-lg">\n                                Farmers receive updates directly on their devices, enabling quick action and informed decisions.\n                            </p>'
);

// Step 4: Satisfaction -> Feedback
fileContent = fileContent.replace(
    /<h3 class="text-2xl font-bold text-gray-900 font-heading mb-4">4\. Client Satisfaction<\/h3>\s*<p class="text-gray-600 font-body leading-relaxed text-lg">\s*Our dedicated support team ensures a smooth experience and builds long-term relationships\.\s*<\/p>/g,
    '<h3 class="text-2xl font-bold text-gray-900 font-heading mb-4">4. Feedback & Continuous Improvement</h3>\n                            <p class="text-gray-600 font-body leading-relaxed text-lg">\n                                Farmers can ask questions and share feedback, fostering a responsive and continuously improving system.\n                            </p>'
);

// 6. Why Choose Us / Values Cards
// Card 1: Quality Assurance -> Timely Information
fileContent = fileContent.replace(
    /<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Quality Assurance<\/h3>\s*<p class="text-gray-600 font-body">Rigorous checks ensure only the best products reach you\.<\/p>/g,
    '<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Timely Information</h3>\n                        <p class="text-gray-600 font-body">Advisories and updates delivered in real time to minimize delays in decision making.</p>'
);

// Card 2: Fair Trade -> Farmer-Centered Design
fileContent = fileContent.replace(
    /<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Fair Trade<\/h3>\s*<p class="text-gray-600 font-body">Ethical sourcing that empowers local farming communities\.<\/p>/g,
    '<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Farmer-Centered Design</h3>\n                        <p class="text-gray-600 font-body">Built with input from farmers, extension workers, and district agricultural officers in Gomba District.</p>'
);

// Card 3: Global Reach -> Peer Knowledge Sharing
fileContent = fileContent.replace(
    /<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Global Reach<\/h3>\s*<p class="text-gray-600 font-body">Reliable export logistics to destinations worldwide\.<\/p>/g,
    '<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Peer Knowledge Sharing</h3>\n                        <p class="text-gray-600 font-body">Farmers can share experiences and learn from each other, not just from experts.</p>'
);

// Card 4: Expert Team -> Reliable & Secure
fileContent = fileContent.replace(
    /<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Expert Team<\/h3>\s*<p class="text-gray-600 font-body">Industry professionals dedicated to your success\.<\/p>/g,
    '<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Reliable & Secure</h3>\n                        <p class="text-gray-600 font-body">Role-based access ensures that the right people see and manage the right information.</p>'
);


fs.writeFileSync('c:/xampp/htdocs/FarmConnect/home.php', fileContent, 'utf8');
console.log('Replacement complete.');
