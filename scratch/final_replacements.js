const fs = require('fs');

function replaceInFile(filePath, replacements) {
    let content = fs.readFileSync(filePath, 'utf8');
    replacements.forEach(rep => {
        content = content.split(rep.target).join(rep.replacement);
    });
    fs.writeFileSync(filePath, content, 'utf8');
}

// Replacements for about.php
const aboutReplacements = [
    {
        target: "Meet the team driving Elimani Agro’s mission to \n" +
                "deliver world-class agricultural products with passion and expertise.",
        replacement: "Meet the team driving FIASS’s mission to deliver world-class agricultural advisory services with passion and expertise."
    },
    {
        target: "Ggayi steers Elimani Agro with over a decade\n" +
                " of agribusiness expertise, driving strategic growth and global impact.",
        replacement: "Ggayi steers FIASS with over a decade of agribusiness expertise, driving strategic growth and agricultural impact."
    },
    {
        target: "Daniel ensures seamless operations, managing\n" +
                " sourcing and logistics to deliver top-quality products globally.",
        replacement: "Daniel ensures seamless operations, managing advisory resources and logistics to deliver top-quality support to farmers."
    },
    {
        target: "Rebecca drives financial strategy, fostering robust trade partnerships for sustainable growth.",
        replacement: "Rebecca drives public relations strategy, fostering robust partnerships for sustainable agricultural development."
    },
    {
        target: "Moshin drives Elimani Agro’s digital \n" +
                "innovation, developing robust software solutions to enhance operational \n" +
                "efficiency and global reach.",
        replacement: "Moshin drives FIASS’s digital innovation, developing robust software solutions to enhance operational efficiency and agricultural reach."
    }
];

// Replacements for contact.php
const contactReplacements = [
    {
        target: "https://twitter.com/ElimaniAgro",
        replacement: "https://twitter.com/FIASS_Gomba"
    },
    {
        target: "https://www.linkedin.com/company/ElimaniAgroTrading",
        replacement: "https://www.linkedin.com/company/FIASS_Gomba"
    },
    {
        target: "https://www.instagram.com/ElimaniAgroTrading",
        replacement: "https://www.instagram.com/FIASS_Gomba"
    },
    {
        target: "Hello%20Elimani%20Agro%20Trading",
        replacement: "Hello%20FIASS"
    }
];

replaceInFile('c:/xampp/htdocs/FarmConnect/about.php', aboutReplacements);
replaceInFile('c:/xampp/htdocs/FarmConnect/contact.php', contactReplacements);

console.log('Replacements completed.');
