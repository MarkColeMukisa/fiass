const fs = require('fs');

function cleanFile(filePath) {
    if (!fs.existsSync(filePath)) return;
    let content = fs.readFileSync(filePath, 'utf8');
    
    // Generic replacements for remaining legacy terms
    content = content.replace(/global exporter/gi, 'regional provider');
    content = content.replace(/exporter of/gi, 'provider of');
    content = content.replace(/export process/gi, 'advisory process');
    content = content.replace(/sourcing to export/gi, 'information to advisory');
    content = content.replace(/to export,/gi, 'to advisory,');
    content = content.replace(/shipment\./gi, 'update.');
    content = content.replace(/Export Process/g, 'Advisory Process');
    
    fs.writeFileSync(filePath, content, 'utf8');
    console.log(`Cleaned ${filePath}`);
}

cleanFile('c:/xampp/htdocs/FarmConnect/home.php');
cleanFile('c:/xampp/htdocs/FarmConnect/about.php');
cleanFile('c:/xampp/htdocs/FarmConnect/contact.php');
cleanFile('c:/xampp/htdocs/FarmConnect/header.php');
cleanFile('c:/xampp/htdocs/FarmConnect/footer.php');
