import { execFileSync } from 'node:child_process';
import { mkdirSync, writeFileSync } from 'node:fs';

const rendered = execFileSync(process.env.PHP_BINARY || 'php', ['index.php'], { encoding: 'utf8' });
const html = rendered.replaceAll('hakkimizda.php', 'hakkimizda.html').replaceAll('iletisim.php', 'iletisim.html').replaceAll('blog.php', 'blog.html');
if (!html.startsWith('<!doctype html>') || !html.includes('</html>')) {
  throw new Error('PHP did not produce a complete HTML page.');
}
mkdirSync('static', { recursive: true });
writeFileSync('static/index.html', html, 'utf8');
console.log('Updated static/index.html from PHP templates.');

await import('./about.mjs');

await import('./contact.mjs');

await import('./blog.mjs');
