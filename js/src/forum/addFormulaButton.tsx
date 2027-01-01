import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import TextEditorButton from 'flarum/common/components/TextEditorButton';
import styleSelectedText from 'flarum/common/utils/styleSelectedText';

export default function addFormulaButton() {
  extend('flarum/common/components/TextEditor', 'toolbarItems', function (this: any, items) {
    const [prefix, suffix] = app.forum.attribute('katexSingleDollar') ? ['$', '$'] : ['\\(', '\\)'];

    items.add(
      'katex',
      <TextEditorButton
        icon="fas fa-square-root-variable"
        title={app.translator.trans('datlechin-katex.forum.composer.formula_tooltip', {}, true)}
        onclick={() =>
          styleSelectedText(this.attrs.composer.editor.el, {
            prefix,
            suffix,
            blockPrefix: '$$',
            blockSuffix: '$$',
            trimFirst: true,
          } as Parameters<typeof styleSelectedText>[1])
        }
      />,
      50
    );
  });
}
