const DELIMITERS = /^\s*(?:\$\$?|\\[([]|\[i?math\])([\s\S]*?)(?:\$\$?|\\[)\]]|\[\/i?math\])\s*$/;

// The formula is drawn in a shadow root and its source stays in the page, which is what
// quoting, search and the composer preview read.
export default class KatexFormula extends HTMLElement {
  private observer = new MutationObserver(() => this.draw());

  get tex(): string {
    const source = this.textContent ?? '';

    return source.match(DELIMITERS)?.[1] ?? source;
  }

  connectedCallback(): void {
    this.observer.observe(this, { childList: true, characterData: true, subtree: true });
    this.draw();
  }

  disconnectedCallback(): void {
    this.observer.disconnect();
  }

  private async draw(): Promise<void> {
    try {
      const { default: drawFormula } = await import('./drawFormula');

      drawFormula(this);
    } catch (error) {
      console.error('[datlechin-katex]', error);
    }
  }
}

if (!customElements.get('katex-formula')) {
  customElements.define('katex-formula', KatexFormula);
}
