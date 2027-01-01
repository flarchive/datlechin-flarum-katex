import path from 'path';
import { jest } from '@jest/globals';

const drawFormula = jest.fn();
jest.unstable_mockModule(path.resolve(process.cwd(), 'src/forum/drawFormula.ts'), () => ({ default: drawFormula }));

const { default: KatexFormula } = await import('../../src/forum/KatexFormula');

const tick = () => new Promise((resolve) => setTimeout(resolve, 20));

const formula = (source: string) => {
  const element = document.createElement('katex-formula') as InstanceType<typeof KatexFormula>;
  element.textContent = source;
  return element;
};

describe('KatexFormula', () => {
  afterEach(() => {
    document.body.replaceChildren();
    drawFormula.mockClear();
  });

  it.each([
    ['$x$', 'x'],
    ['$$\nx\n$$', '\nx\n'],
    ['\\(x\\)', 'x'],
    ['\\[x\\]', 'x'],
    ['[math]x[/math]', 'x'],
    ['[imath]x[/imath]', 'x'],
    ['$\\$5$', '\\$5'],
    ['\\(a\\,b\\\\c\\)', 'a\\,b\\\\c'],
    ['x', 'x'],
  ])('reads the TeX out of %j', (source, tex) => {
    expect(formula(source).tex).toBe(tex);
  });

  it('draws when added to the page and again when its source changes', async () => {
    const element = formula('$x$');
    await tick();
    expect(drawFormula).not.toHaveBeenCalled();

    document.body.append(element);
    await tick();
    expect(drawFormula).toHaveBeenCalledTimes(1);

    element.firstChild!.nodeValue = '$y$';
    await tick();
    expect(drawFormula).toHaveBeenCalledTimes(2);
  });

  it('stops watching once removed', async () => {
    const element = formula('$x$');
    document.body.append(element);
    await tick();
    element.remove();
    element.textContent = '$y$';
    await tick();
    expect(drawFormula).toHaveBeenCalledTimes(1);
  });
});
