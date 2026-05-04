const fs = require('fs');

function replaceHeader(filePath) {
    let content = fs.readFileSync(filePath, 'utf-8');
    const newContent = content.replace(
        /    <!-- Top Navigation -->\s*<section class="bg-green-600 text-white">[\s\S]*?<\/script>/,
        "    <?php include 'header.php'; ?>"
    );
    fs.writeFileSync(filePath, newContent, 'utf-8');
}

replaceHeader('c:/xampp/htdocs/FarmConnect/home.html');
replaceHeader('c:/xampp/htdocs/FarmConnect/about.html');
replaceHeader('c:/xampp/htdocs/FarmConnect/contact.html');
