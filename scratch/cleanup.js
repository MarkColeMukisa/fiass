const fs = require('fs');
let content = fs.readFileSync('c:/xampp/htdocs/FarmConnect/home.php', 'utf8');

// Fix "FIASS Agro"
content = content.replace(/FIASS Agro/g, 'FIASS');

// Fix "Advisory Resources" grid cards
// Card 1
content = content.replace(/<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Premium Coffee[\s\S]*?<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-4">[\s\S]*?Experience the rich flavors of our premium coffee products, sourced from the[\s\S]*?finest coffee beans\.[\s\S]*?<\/p>/g, 
'<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Market Price Updates</h3>\n                                    <p class="text-gray-600 font-body mb-4">\n                                        Stay informed with the latest market prices for crops in Gomba District to negotiate better deals.\n                                    </p>');

// Card 2
content = content.replace(/<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Coffee Beans[\s\S]*?<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-4">[\s\S]*?Explore our high-quality coffee beans, carefully sourced from the best[\s\S]*?coffee-growing regions\.[\s\S]*?<\/p>/g, 
'<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Agro-Input Suppliers</h3>\n                                    <p class="text-gray-600 font-body mb-4">\n                                        Connect with verified suppliers of seeds, fertilizers, and tools in your area.\n                                    </p>');

// Card 3
content = content.replace(/<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Cocoa Powder[\s\S]*?<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-4">[\s\S]*?Discover our premium cocoa powder, processed from top-grade cocoa beans for[\s\S]*?exceptional quality\.[\s\S]*?<\/p>/g, 
'<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Climate Smart Farming</h3>\n                                    <p class="text-gray-600 font-body mb-4">\n                                        Learn techniques to adapt your farming practices to changing weather patterns.\n                                    </p>');

// Card 4
content = content.replace(/<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Premium Vanilla[\s\S]*?<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-4">[\s\S]*?Discover our premium vanilla products, known for[\s\S]*?their exceptional quality and rich flavor, sourced from sustainable[\s\S]*?farms\.[\s\S]*?<\/p>/g, 
'<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Weather Forecasting</h3>\n                                    <p class="text-gray-600 font-body mb-4">\n                                        Access localized weather forecasts to plan planting and harvesting effectively.\n                                    </p>');

// Card 5
content = content.replace(/<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Quality Cocoa<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-4">[\s\S]*?Explore our high-quality cocoa beans, perfect[\s\S]*?for creating delicious chocolate products, grown with care and[\s\S]*?precision\.[\s\S]*?<\/p>/g, 
'<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Pest Management</h3>\n                                    <p class="text-gray-600 font-body mb-4">\n                                        Receive alerts and actionable advice to control pests and minimize crop loss.\n                                    </p>');

// Card 6
content = content.replace(/<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Quality Maize<\/h3>[\s\S]*?<p class="text-gray-600 font-body mb-4">[\s\S]*?We offer top-grade maize products that meet international quality standards,[\s\S]*?ideal for global markets\.[\s\S]*?<\/p>/g, 
'<h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Livestock Care</h3>\n                                    <p class="text-gray-600 font-body mb-4">\n                                        Get expert veterinary advice and tips for maintaining healthy livestock in Gomba.\n                                    </p>');


// Fix "Why Choose FIASS" section text
// Check if "Partner with us for premium agricultural products backed" is there
content = content.replace(/Partner with us for premium agricultural products backed[\s\S]*?by a commitment to quality and sustainability\./g, 
'Partner with us for reliable agricultural information backed by a commitment to farmer empowerment and sustainability.');

// Testimonials
content = content.replace(/We proudly share feedback[\s\S]*?from farmers about how FIASS delivers[\s\S]*?premium agricultural products with unmatched quality and reliability\./g, 
'We proudly share feedback from farmers about how FIASS delivers timely and actionable agricultural advisories with unmatched reliability.');

fs.writeFileSync('c:/xampp/htdocs/FarmConnect/home.php', content, 'utf8');
console.log('Cleanup script executed.');
