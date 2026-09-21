import { readFileSync, writeFileSync } from 'node:fs';

const home = readFileSync('static/index.html', 'utf8');
const description = 'Birlikte görünür olalım. Açıkhavada ile iletişime geçin: 0544 452 05 71 — iletisim@acikhavada.com.';
const header = home.slice(0, home.indexOf('<main'))
  .replace(/<title>.*?<\/title>/, '<title>İletişim — Açıkhavada</title>')
  .replace(/<meta name="description" content="[^"]*">/, `<meta name="description" content="${description}">`)
  .replace(/<meta property="og:title" content="[^"]*">/, '<meta property="og:title" content="İletişim — Açıkhavada">')
  .replace(/<meta property="og:description" content="[^"]*">/, `<meta property="og:description" content="${description}">`)
  .replace('<body>', '<body class="contact-page-body">')
  .replace('href="iletisim.html"', 'href="iletisim.html" aria-current="page"');
const footer = home.slice(home.indexOf('<footer'));
writeFileSync('static/iletisim.html', header + readFileSync('includes/contact-content.html', 'utf8') + '\n' + footer, 'utf8');
