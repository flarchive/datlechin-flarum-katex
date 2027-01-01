# KaTeX

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](https://github.com/datlechin/flarum-katex/blob/main/LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-katex.svg)](https://packagist.org/packages/datlechin/flarum-katex) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-katex.svg)](https://packagist.org/packages/datlechin/flarum-katex) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

Write math in posts with TeX. Rendered by [KaTeX](https://katex.org), served from your own forum.

![A question and an answer with formulas](https://raw.githubusercontent.com/datlechin/flarum-katex/main/screenshots/discussion.png)

## Install

```sh
composer require datlechin/flarum-katex
```

Enable KaTeX under Admin > Extensions. Needs Flarum 2.1 and PHP 8.3.

## Write math

| | In a sentence | On its own line |
| --- | --- | --- |
| Dollars | `$x^2$` | `$$x^2$$` |
| LaTeX | `\(x^2\)` | `\[x^2\]` |
| BBCode | `[imath]x^2[/imath]` | `[math]x^2[/math]` |

- The toolbar button wraps the selected text.
- Chemistry works with `\ce`, such as `$\ce{2H2 + O2 -> 2H2O}$`.
- A formula can span lines, but not a blank line.
- `\$` is a plain dollar sign.
- A mistake in a formula shows in red, and the rest of the post is unaffected.

KaTeX lists [the functions it supports](https://katex.org/docs/supported.html).

### Prices

"$5 and $10" stays as written: a closing `$` can't follow a space or come before a digit. If prices still get mistaken for math, turn off **Use $...$ for math in a sentence** in the extension's settings.

### Quoting and copying

Both give back the TeX, not the drawn symbols.

## Posts from before

Posts are read when they are saved, so older ones keep showing their dollar signs until they are edited. To update them all:

```sh
php flarum katex:reparse
```

It only changes posts where it finds math, and doesn't mark them as edited. Back up the database first.

Posts written with [MathRen](https://github.com/the-turk/flarum-mathren) for Flarum 1 using `[math]` and `[imath]` show without it. Those using `$$` need the command.

## Privacy

KaTeX and its fonts come from your forum. No CDN is used. The library loads only on pages that have a formula.

## Update

```sh
composer update datlechin/flarum-katex
php flarum migrate
php flarum assets:publish
php flarum cache:clear
```

`assets:publish` copies the fonts. The [changelog](https://github.com/datlechin/flarum-katex/blob/main/CHANGELOG.md) lists what changed.

## Sponsors

If this extension is useful to you, you can sponsor the work via [GitHub Sponsors](https://github.com/sponsors/datlechin) or [Buy Me a Coffee](https://buymeacoffee.com/ngoquocdat).

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-katex)
- [GitHub](https://github.com/datlechin/flarum-katex)
- [Report an issue](https://github.com/datlechin/flarum-katex/issues)
