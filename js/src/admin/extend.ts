import app from 'flarum/admin/app';
import Extend from 'flarum/common/extenders';

export default [
  new Extend.Admin().setting(() => ({
    setting: 'datlechin-katex.single_dollar',
    type: 'boolean',
    label: app.translator.trans('datlechin-katex.admin.settings.single_dollar_label'),
    help: app.translator.trans('datlechin-katex.admin.settings.single_dollar_help'),
  })),
];
