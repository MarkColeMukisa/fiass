const fs = require('fs');

function replaceFooter(filePath) {
    let content = fs.readFileSync(filePath, 'utf-8');
    const newContent = content.replace(
        /<footer class="bg-gradient-to-b from-gray-900 to-black text-white py-16">[\s\S]*?<\/footer>/,
        "<?php include 'footer.php'; ?>"
    );
    fs.writeFileSync(filePath, newContent, 'utf-8');
}

replaceFooter('c:/xampp/htdocs/FarmConnect/home.php');
replaceFooter('c:/xampp/htdocs/FarmConnect/about.php');
replaceFooter('c:/xampp/htdocs/FarmConnect/contact.php');
