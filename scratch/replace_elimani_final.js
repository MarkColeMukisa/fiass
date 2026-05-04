const fs = require('fs');
let fileContent = fs.readFileSync('c:/xampp/htdocs/FarmConnect/home.php', 'utf8');

fileContent = fileContent.replace(/Elimani Agro Trading Co\. Limited/g, 'FIASS');
fileContent = fileContent.replace(/Elimani Agro’s/g, 'FIASS’s');
fileContent = fileContent.replace(/Elimani Agro Trading/g, 'FIASS');
fileContent = fileContent.replace(/Elimani Agro/g, 'FIASS');
fileContent = fileContent.replace(/"Elimani/g, '"FIASS');

fs.writeFileSync('c:/xampp/htdocs/FarmConnect/home.php', fileContent, 'utf8');
console.log('Final Elimani replacements complete.');
