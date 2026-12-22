// Zet de stijl, lettertypes en beelden van het ontwerp in het WordPress-thema.
import { copyFileSync, readdirSync, readFileSync, writeFileSync } from 'node:fs';

const assets = 'wordpress/de-keeting/assets';
writeFileSync(`${assets}/keeting.css`, readFileSync('src/keeting.css', 'utf8'));
for (const font of readdirSync('src/fonts')) copyFileSync(`src/fonts/${font}`, `${assets}/fonts/${font}`);
for (const image of readdirSync('src/assets')) copyFileSync(`src/assets/${image}`, `${assets}/images/${image}`);
copyFileSync('public/favicon.svg', `${assets}/images/favicon.svg`);
console.log('WordPress-thema bijgewerkt.');
