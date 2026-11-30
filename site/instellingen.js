/*
 * ============================================================
 *  INSTELLINGEN ZUIDELIJKE REGATTA
 * ============================================================
 *  Pas alleen de waarden tussen de "aanhalingstekens" aan,
 *  of zet true / false (zonder aanhalingstekens).
 *  Laat de komma's aan het eind van elke regel staan.
 *  Opslaan = "Commit changes" in GitHub. Na 1-2 minuten staat
 *  de wijziging op de site. Klopt er iets niet in dit bestand,
 *  dan blijft de vorige versie van de site gewoon online.
 * ============================================================
 */
window.ZR_INSTELLINGEN = {

	// Eerste en laatste wedstrijddag, als "JJJJ-MM-DD".
	eersteDag: "2027-05-01",
	laatsteDag: "2027-05-02",

	// Officiële starttijd eerste race, als "09:00".
	// Laat leeg ("") zolang die niet officieel is: dan toont de countdown alleen dagen.
	starttijd: "",

	// Locatie en navigatieadres (voor de routeknop).
	locatie: "Watersportbaan Tilburg",
	adres: "Beekse Bergen 5, 5081 NJ Hilvarenbeek",

	// Eigen routelink (optioneel). Leeg = automatisch Google Maps naar het adres.
	routeLink: "",

	// Time-Team: editiepagina 2027 met programma en loting.
	// Zolang leeg staat er "Het programma volgt" en is er geen knop.
	timeTeamLink: "",

	// Uitslagen, alleen als die op een andere pagina staan dan het programma.
	uitslagenLink: "",

	// Countdown en roeispel tonen (true) of verbergen (false).
	toonCountdown: true,
	toonSpel: true,

	// Wedstrijdmededeling bovenaan elke pagina. Leeg = geen mededeling.
	mededeling: "",
	mededelingLink: ""
};
