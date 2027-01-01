const PRIORITY = -100;

const DELIMITERS = [
	['$$', '$$'],
	['$', '$'],
	['\\(', '\\)'],
	['\\[', '\\]'],
	['[math]', '[/math]'],
	['[imath]', '[/imath]']
];

const DISPLAY = ['$$', '\\[', '[math]'];

matches.forEach((match) =>
{
	const source = match[0][0];
	const start = match[0][1];
	const end = start + source.length;

	if (source === '\\$')
	{
		addTagPair('MATHESC', start, 1, end, 0, PRIORITY);

		return;
	}

	const delimiters = DELIMITERS.find((pair) => source.indexOf(pair[0]) === 0);

	if (!delimiters)
	{
		return;
	}

	const open = delimiters[0];
	const close = delimiters[1];

	if (!source.slice(open.length, -close.length).trim())
	{
		return;
	}

	if (open === '$' && start > 0 && /[0-9A-Za-z]/.test(text.charAt(start - 1)))
	{
		return;
	}

	addTagPair(DISPLAY.indexOf(open) < 0 ? 'IMATH' : 'MATH', start, open.length, end - close.length, close.length, PRIORITY)
		.setAttributes({ 'open': open, 'close': close });
});
