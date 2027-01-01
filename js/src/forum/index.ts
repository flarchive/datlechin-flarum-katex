import './KatexFormula';
import addFormulaButton from './addFormulaButton';
import app from 'flarum/forum/app';

app.initializers.add('datlechin-katex', addFormulaButton);
