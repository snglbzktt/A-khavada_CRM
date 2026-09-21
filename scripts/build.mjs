import { mkdirSync, copyFileSync, cpSync, readdirSync } from 'node:fs';
import './about.mjs';
import './contact.mjs';
import './blog.mjs';

mkdirSync('dist', { recursive: true });
copyFileSync('static/index.html', 'dist/index.html');
copyFileSync('static/hakkimizda.html', 'dist/hakkimizda.html');
copyFileSync('static/iletisim.html', 'dist/iletisim.html');
for (const name of readdirSync('static').filter(name => /^blog(?:-.*)?\.html$/.test(name))) copyFileSync(`static/${name}`, `dist/${name}`);
cpSync('assets', 'dist/assets', { recursive: true });
console.log('Static site built in dist/');
