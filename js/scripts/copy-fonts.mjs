import { copyFileSync, mkdirSync, readFileSync, readdirSync, rmSync, writeFileSync } from 'node:fs';

const katex = new URL('../node_modules/katex/', import.meta.url);
const fonts = new URL('../../assets/fonts/', import.meta.url);

rmSync(fonts, { recursive: true, force: true });
mkdirSync(fonts, { recursive: true });

for (const file of readdirSync(new URL('dist/fonts/', katex))) {
  if (file.endsWith('.woff2')) copyFileSync(new URL(`dist/fonts/${file}`, katex), new URL(file, fonts));
}

copyFileSync(new URL('LICENSE', katex), new URL('../LICENSE-katex.txt', fonts));

const faces = readFileSync(new URL('dist/katex.min.css', katex), 'utf8').match(/@font-face\s*{[^}]*}/g);

const less = faces.map((face) =>
  face
    .replace(/src:url\(fonts\/([^)]+\.woff2)\)[^}]*}/, 'src:url("PATH/$1") format("woff2")}')
    .replace(/([{;])/g, '$1\n  ')
    .replace(/}$/, ';\n}')
    .replace(/:(?=\S)/g, ': ')
    .replace('{', ' {')
    .replace('PATH', '@{katex-font-path}')
);

writeFileSync(
  new URL('../../less/fonts.less', import.meta.url),
  `// Written by js/scripts/copy-fonts.mjs.\n@katex-font-path: "./extensions/datlechin-katex/fonts";\n\n${less.join('\n')}\n`
);
