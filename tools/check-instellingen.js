// Controleert site/instellingen.js voordat de site online gaat. Faalt bij een fout, zodat de vorige versie blijft staan.
const fs = require('fs');
const vm = require('vm');
const file = process.argv[2] || 'site/instellingen.js';
const ctx = { window: {} };
try {
	vm.runInNewContext(fs.readFileSync(file, 'utf8'), ctx, { filename: file });
} catch (e) {
	console.error('Fout in ' + file + ': ' + e.message + '\nControleer aanhalingstekens en komma\'s.');
	process.exit(1);
}
const s = ctx.window.ZR_INSTELLINGEN;
const errors = [];
if (!s || typeof s !== 'object') errors.push('ZR_INSTELLINGEN ontbreekt.');
else {
	const date = /^\d{4}-\d{2}-\d{2}$/;
	if (!date.test(s.eersteDag)) errors.push('eersteDag moet zijn als "2027-05-01".');
	if (!date.test(s.laatsteDag)) errors.push('laatsteDag moet zijn als "2027-05-02".');
	if (date.test(s.eersteDag) && date.test(s.laatsteDag) && s.laatsteDag < s.eersteDag) errors.push('laatsteDag ligt voor eersteDag.');
	if (s.starttijd && !/^([01]\d|2[0-3]):[0-5]\d$/.test(s.starttijd)) errors.push('starttijd moet zijn als "09:00" of leeg "".');
	for (const k of ['routeLink', 'timeTeamLink', 'uitslagenLink', 'mededelingLink']) {
		if (s[k] && !/^https?:\/\//.test(s[k])) errors.push(k + ' moet beginnen met https:// (of leeg zijn).');
	}
	for (const k of ['toonCountdown', 'toonSpel']) {
		if (typeof s[k] !== 'boolean') errors.push(k + ' moet true of false zijn (zonder aanhalingstekens).');
	}
}
if (errors.length) { console.error('Fouten in ' + file + ':\n- ' + errors.join('\n- ')); process.exit(1); }
console.log('instellingen.js is in orde.');
