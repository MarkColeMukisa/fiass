const fs = require('fs');

let fileContent = fs.readFileSync('c:/xampp/htdocs/FarmConnect/home.php', 'utf8');

// Alt texts
fileContent = fileContent.replace(/Sustainable Farming at Elimani Agro/g, 'Farmers Information & Advisory Support System');

// WhatsApp URLs
fileContent = fileContent.replace(/text=Hello%2C\+I\+would\+like\+to\+order\+premium\+vanilla\+beans\+from\+Elimani\+Agro\+Trading\+Co\.\+Limited\./g, 'text=Hello%2C+I+want+to+subscribe+to+Weather+Alerts+via+FIASS.');
fileContent = fileContent.replace(/text=Hello%2C\+I%E2%80%99m\+interested\+in\+ordering\+premium\+coffee\+beans\+from\+Elimani\+Agro\+Trading\+Co\.\+Limited\./g, 'text=Hello%2C+I+want+to+subscribe+to+Market+Prices+via+FIASS.');
fileContent = fileContent.replace(/text=Hello%2C\+I\+would\+like\+to\+order\+high-quality\+maize\+from\+Elimani\+Agro\+Trading\+Co\.\+Limited\./g, 'text=Hello%2C+I+want+to+subscribe+to+Pest+Advisories+via+FIASS.');
fileContent = fileContent.replace(/text=Hello%2C\+I%E2%80%99m\+interested\+in\+ordering\+premium\+cocoa\+beans\+from\+Elimani\+Agro\+Trading\+Co\.\+Limited\./g, 'text=Hello%2C+I+want+to+subscribe+to+Farming+Best+Practices+via+FIASS.');
fileContent = fileContent.replace(/text=Hello%2C\+I\+would\+like\+to\+order\+premium\+rice\+from\+Elimani\+Agro\+Trading\+Co\.\+Limited\./g, 'text=Hello%2C+I+want+to+join+the+Community+Forums+via+FIASS.');
fileContent = fileContent.replace(/text=Hello%20Elimani%20Agro%20Trading,%20I%20have%20a%20question!/g, 'text=Hello%20FIASS,%20I%20have%20a%20question!');


// "Why Choose Us" section heading and text
fileContent = fileContent.replace(/Why Choose Elimani Agro Trading Co\. Limited/g, 'Why Choose FIASS');
fileContent = fileContent.replace(
    /standards\. Elevate your business with Elimani Agro Trading Co\. Limited\./g,
    'Elevate your farming practices with timely advisories and support from FIASS.'
);

// "Testimonials" section
fileContent = fileContent.replace(/from our clients about how Elimani Agro Trading Co\. Limited delivers/g, 'from farmers about how FIASS delivers');

// Testimonial 1
fileContent = fileContent.replace(/"Elimani\s*Agro’s premium vanilla and cocoa beans have elevated our product line./g, '"FIASS timely weather alerts have elevated our planting strategies.');

// Testimonial 2
fileContent = fileContent.replace(/premium coffee beans from Elimani Agro are exceptional\. Their efficient\s*export process ensures timely deliveries, strengthening our supply/g, 'market prices from FIASS are exceptional. Their efficient advisory delivery ensures timely decisions, strengthening our farm\'s income');

// Testimonial 3
fileContent = fileContent.replace(/"Elimani\s*Agro is a reliable partner\. The quality of their maize and rice is/g, '"FIASS is a reliable partner. The quality of their pest advisories is');

// Testimonial 4
fileContent = fileContent.replace(/quality of Elimani Agro’s coffee and cocoa beans is outstanding\. Their\s*commitment to sustainability aligns perfectly with our brand values\."/g, 'quality of FIASS’s extension guidance is outstanding. Their commitment to sustainable farming aligns perfectly with our district goals."');

// Testimonial 5
fileContent = fileContent.replace(/"Elimani\s*Agro consistently delivers top-notch agricultural products\. Their\s*vanilla and coffee beans are a favorite among our customers\."/g, '"FIASS consistently delivers top-notch agricultural advice. Their pest and disease alerts are a favorite among our farmers."');

// Testimonial 6
fileContent = fileContent.replace(/"Elimani\s*Agro has exceeded our expectations\. Their seamless export process\s*and high-quality products make them our go-to supplier\."/g, '"FIASS has exceeded our expectations. Their seamless information delivery and high-quality advisories make them our go-to support system."');

// "Premium Agricultural Products" (Line 2673)
fileContent = fileContent.replace(/Our Agricultural Products/g, 'Advisory Resources');
fileContent = fileContent.replace(/Discover our range of high-quality agricultural\s*products, sourced sustainably and crafted to meet international/g, 'Discover our range of high-quality agricultural advisories, sourced from experts and crafted to meet local farmer needs.');

// "Quality Assurance" etc in "Why Choose Us" section cards
fileContent = fileContent.replace(/<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Quality Assurance<\/h3>/g, '<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Timely Information</h3>');
fileContent = fileContent.replace(/<p class="text-gray-600 font-body">Rigorous checks ensure only the best products reach you\.<\/p>/g, '<p class="text-gray-600 font-body">Advisories and updates delivered in real time to minimize delays in decision making.</p>');

fileContent = fileContent.replace(/<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Fair Trade<\/h3>/g, '<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Farmer-Centered Design</h3>');
fileContent = fileContent.replace(/<p class="text-gray-600 font-body">Ethical sourcing that empowers local farming communities\.<\/p>/g, '<p class="text-gray-600 font-body">Built with input from farmers, extension workers, and district agricultural officers in Gomba District.</p>');

fileContent = fileContent.replace(/<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Global Reach<\/h3>/g, '<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Peer Knowledge Sharing</h3>');
fileContent = fileContent.replace(/<p class="text-gray-600 font-body">Reliable export logistics to destinations worldwide\.<\/p>/g, '<p class="text-gray-600 font-body">Farmers can share experiences and learn from each other, not just from experts.</p>');

fileContent = fileContent.replace(/<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Expert Team<\/h3>/g, '<h3 class="text-xl font-bold text-gray-900 font-heading mb-3">Reliable & Secure</h3>');
fileContent = fileContent.replace(/<p class="text-gray-600 font-body">Industry professionals dedicated to your success\.<\/p>/g, '<p class="text-gray-600 font-body">Role-based access ensures that the right people see and manage the right information.</p>');

fs.writeFileSync('c:/xampp/htdocs/FarmConnect/home.php', fileContent, 'utf8');
console.log('Replacements completed successfully.');
