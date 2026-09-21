import { readFileSync, writeFileSync } from 'node:fs';

const home = readFileSync('static/index.html', 'utf8');
let header = home.slice(0, home.indexOf('<main'));
header = header.replace(/<title>.*?<\/title>/, '<title>Hakkımızda — Açıkhavada</title>')
  .replace(/<meta name="description" content="[^"]*">/, '<meta name="description" content="Fikirleri şehrin içine taşıyoruz. Şehir hareket eder. Markanız onunla birlikte yaşar.">')
  .replace(/<meta property="og:title" content="[^"]*">/, '<meta property="og:title" content="Hakkımızda — Açıkhavada">')
  .replace(/<meta property="og:description" content="[^"]*">/, '<meta property="og:description" content="Fikirleri şehrin içine taşıyoruz.">')
  .replace('<body>', '<body class="about-page">')
  .replace('href="hakkimizda.html"', 'href="hakkimizda.html" aria-current="page"');
const footer = home.slice(home.indexOf('<footer'));
writeFileSync('static/hakkimizda.html', header + readFileSync('includes/about-content.html', 'utf8').replaceAll('iletisim.php', 'iletisim.html') + '\n' + footer, 'utf8');
