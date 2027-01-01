import katex from 'katex';
import 'katex/contrib/mhchem';
import katexStyles from 'katex/dist/katex.min.css';
import type KatexFormula from './KatexFormula';

const styles = new CSSStyleSheet();

// Fonts only load from the page's own stylesheet: see less/fonts.less.
styles.replaceSync(
  katexStyles.replace(/@font-face\s*{[^}]*}/g, '') +
    `
    .katex-display { margin: 0; }
    .katex-error { white-space: pre-wrap; }
    .formula { user-select: none; -webkit-user-select: none; }
    .source { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); white-space: pre; }
    `
);

function createRoot(element: KatexFormula): ShadowRoot {
  const root = element.attachShadow({ mode: 'open' });

  root.adoptedStyleSheets = [styles];
  // The slot holds the source out of sight, so copying a post copies its TeX.
  root.innerHTML = '<span class="formula"></span><span class="source" aria-hidden="true"><slot></slot></span>';

  return root;
}

export default function drawFormula(element: KatexFormula): void {
  const root = element.shadowRoot ?? createRoot(element);

  katex.render(element.tex, root.querySelector<HTMLElement>('.formula')!, {
    displayMode: element.hasAttribute('display'),
    throwOnError: false,
    errorColor: 'var(--error-color)',
    strict: 'ignore',
    maxSize: 20,
    maxExpand: 1000,
  });
}
