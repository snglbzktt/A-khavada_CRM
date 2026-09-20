import { mkdirSync, copyFileSync, cpSync } from 'node:fs';

mkdirSync('dist', { recursive: true });
copyFileSync('static/index.html', 'dist/index.html');
cpSync('assets', 'dist/assets', { recursive: true });
console.log('Static site built in dist/');
