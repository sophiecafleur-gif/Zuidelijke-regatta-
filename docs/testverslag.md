# Testverslag

Getest op 30 november 2026 op een schone installatie van **WordPress 7.1.5 (nl_NL)**, PHP 8.3, met Chromium via Playwright.
Desktop: 1440×900. Mobiel: iPhone 13-emulatie (390×844, touch).

Inrichting via **Dashboard → Zuidelijke Regatta → Pagina's, menu en media installeren**: 21 mediabestanden, 5 pagina's, hoofdmenu en voorpagina in één keer aangemaakt. Geen PHP-fouten of -waarschuwingen van het thema in `debug.log`.

## Pagina's en links
| Test | Resultaat |
|---|---|
| Home, Wedstrijd, Deelnemers, Bezoekers, Locatie & bereikbaarheid laden (HTTP 200), desktop en mobiel | ✅ |
| Onbekende URL geeft de eigen 404-pagina met de drie hoofdlinks | ✅ |
| Interne links gebruiken nette URL's (`/deelnemers/` enz.) | ✅ (na een fix; eerst kwamen `?page_id=`-links in het menu) |
| JavaScript-fouten in de console op alle pagina's | ✅ geen |
| Externe links (KNRB, Time-Team, 9292, Instagram) | ⚠️ niet te openen vanuit de testomgeving; overgenomen van de oude site. Staan in de lijst met te controleren items. |

## Navigatie
| Test | Resultaat |
|---|---|
| Hoofdmenu: Wedstrijd · Deelnemers · Bezoekers · Locatie; “Zuidelijke Regatta” linkt naar Home | ✅ |
| Mobiel menu opent en sluit, toont de vier links groot op groen | ✅ |
| Header leesbaar over de video (donkere verloop-laag links en boven) | ✅ |

## Openingsvideo en clips
| Test | Resultaat |
|---|---|
| Video speelt gedempt en inline, start met het stilstaande bovenaanzicht | ✅ |
| Pauzeknop pauzeert; label wisselt naar “Speel de achtergrondvideo af”; nog eens klikken speelt weer af | ✅ |
| Autoplay geblokkeerd (gesimuleerd): startbeeld blijft staan, knop toont “afspelen”, na klik speelt de video | ✅ |
| “Minder beweging” ingesteld: video en clips laden niet, startbeeld blijft, afspelen kan met de knop | ✅ |
| Mobiel gebruikt de staande video en het staande startbeeld | ✅ |
| Knop “Praktische info” springt naar de strook met de drie links | ✅ |
| Clips laden pas vlak voordat ze in beeld komen en pauzeren als ze uit beeld gaan | ✅ |

Let op: de testbrowser speelt H.264 af, maar bij een paar tests is een WebM-kopie gebruikt. In Chrome, Safari, Edge en Firefox spelen de MP4's gewoon af.

## Countdown (getest met `?zr_now=`)
Zonder starttijd:
| Moment | Getoond |
|---|---|
| nu (30-11-2026) | Aftellen naar de start · **152 dagen** |
| 30-04-2027 23:59 | **1 dag** |
| 01-05-2027 07:30 en 14:00 | **Vandaag start de Zuidelijke Regatta** |
| 02-05-2027 12:00 | Wedstrijddag 2 · De races zijn bezig op de Watersportbaan Tilburg |
| 03-05-2027 00:01 | Tot volgend jaar · De Zuidelijke Regatta 2027 is verreden |

Met starttijd 09:00 en een Time-Team-link:
| Moment | Getoond |
|---|---|
| nu | 151 dagen 16 uur 46 min 26 sec · Eerste race 1 mei om 09:00 · Programma & uitslagen |
| 01-05-2027 08:59:50 | Vandaag start de Zuidelijke Regatta · 00 uur 00 min 10 sec |
| 01-05-2027 09:00:05 | Wedstrijddag 1 · races bezig · Programma & uitslagen |
| 08:59:57 + 4,5 s live doorlopen | slaat netjes om naar Wedstrijddag 1, **nooit negatief** |
| 04-05-2027 | verreden + link **Uitslagen** |

Verder:
- Countdown verborgen in de instellingen → alleen de link *Programma & uitslagen* blijft staan. ✅
- Roeispel verborgen in de instellingen → spelsectie verdwijnt van Home. ✅
- Wedstrijdmededeling aan → groene balk bovenaan elke pagina. ✅
- Time-Team-link ingevuld → knoppen op Deelnemers/Wedstrijd/Bezoekers verschijnen; leeg → statustekst “volgt”. ✅
- Ongeldige starttijd (“9 uur”) wordt door het formulier geweigerd. ✅

## Roeispel “Sprint naar de finish”
| Test | Resultaat |
|---|---|
| Start pas na klik op *Speel de race*; focus gaat naar het spel; “Klaar? – Attention – Go!” | ✅ |
| Desktop, spatiebalk, goed ritme: finish in **0:33,3**, “Je wint de race!”, 25 van 25 perfecte slagen | ✅ |
| *Opnieuw spelen* → nieuwe race tot de finish (0:35,9) | ✅ |
| 12× snel achter elkaar op spatie drukken: boot staat bijna stil (“Veel te vroeg – rustig oprijden”). Ritme wint van snel tikken. | ✅ |
| Spatiebalk buiten het spel scrolt de pagina gewoon | ✅ |
| Focus uit het spel tijdens de race → spel pauzeert (“Verder roeien”) | ✅ |
| Mobiel, tikken op **Roei**: finish in 0:42,4, “Je finisht als 2e van 4”; *Opnieuw spelen* werkt | ✅ |
| Feedback met tekst én vorm (● Perfect, ▲ Goed, ◀ Te vroeg, ▶ Te laat), niet alleen kleur | ✅ |
| Afstand, tijd, tempo (slagen/min) en positie van alle vier de boten zichtbaar | ✅ |

## WordPress-editor
| Test | Resultaat |
|---|---|
| Alle 313 blokken op de vijf pagina's zijn geldig in de editor (geen “onverwachte inhoud”) | ✅ |
| Tekst op Home wijzigen in de editor → opslaan → wijziging direct zichtbaar op de site | ✅ |
| Openingsvideo-blok: zijbalk met video desktop/mobiel, startbeelden, *Vervangen* / *Terug naar standaard* | ✅ |
| Footer bewerkbaar via Weergave → Editor | ✅ |
| Instellingenpagina bruikbaar voor de rol Redacteur (capability `edit_pages`) | ✅ (code); handmatig met een redacteur-account nog te controleren |

## Logo en footer
| Test | Resultaat |
|---|---|
| Logo in de footer op het groen #004225 van het logo zelf, desktop en mobiel | ✅ |
| Zonder ingesteld sitelogo toont de footer het meegeleverde logo | ✅ |
| Inrichting zet het logo als sitelogo en de kompasroos als sitepictogram | ✅ |

## Niet getest
- Echte Safari op iOS (Low Power Mode blokkeert autoplay; de fallback daarvoor is wel getest).
- Gedrag op de hosting van jullie eigen domein (uploadlimiet, cache-plugins). Zet bij een cache-plugin de homepage niet langer dan een paar uur in de cache; de countdown werkt daarna toch bij, via JavaScript.

## Update: ontwerp groen/wit, openingsscherm en kaart (30-11-2026)
| Test | Resultaat |
|---|---|
| Openingsscherm met video in het logo, desktop en mobiel; verdwijnt na ±3 s of bij tikken/toets | ✅ |
| Openingsscherm één keer per bezoek; niet bij 'minder beweging' | ✅ |
| Kaart van de baan: alle 9 punten klikbaar (pin en lijst), desktop en telefoon | ✅ |
| Geen bijschriften onder foto's; 'zandpad' i.p.v. 'jaagpad' op alle pagina's | ✅ |
| Geen horizontale scroll op 1440 px en 390 px | ✅ |
| Alle blokken geldig in de WordPress-editor (334 blokken) | ✅ |
| Statische site (map `site/`) met instellingen, countdown, spel en kaart | ✅ |

## Update: filmische koppen, lopende band, foto's in beeld, nieuwe kaart (30-11-2026)
| Test | Resultaat |
|---|---|
| Paginakoppen met beeldvullende clip en grote titel (4 subpagina's), desktop en telefoon | ✅ |
| Titel op de homepage splitst bij scrollen; menubalk komt mee met voortgangslijn | ✅ |
| Lopende band, getallen die optellen (2 · 4 · 2000), foto's die zijwaarts schuiven (desktop) / veegbaar (telefoon) | ✅ |
| Kaart: Vidar, finish, erevlot, halverwege, start, zandpad langs het Wilhelminakanaal | ✅ |
| Alle blokken geldig in de editor; geen horizontale scroll; spel en instellingen werken in de statische site | ✅ |

## Update: paginakoppen als redactionele kop, lopende band weg (30-11-2026)
| Test | Resultaat |
|---|---|
| Paginakoppen: beeldvullende clip, zin met cursieve serif-woorden linksonder, datum rechtsonder; beeld trekt zich in een kader bij scrollen | ✅ |
| Introductie onder de kop gecentreerd op wit | ✅ |
| Groene lopende band verwijderd | ✅ |
| Alle blokken geldig in de editor; statische site: spel, instellingen, kaart, openingsscherm, geen horizontale scroll | ✅ |

## Update: eenvoudige paginakop (30-11-2026)
| Test | Resultaat |
|---|---|
| Paginakop: grote groene titel op wit, korte zin en datum, brede foto eronder (4 subpagina's), desktop en telefoon | ✅ |
| Lange intro-alinea onder de kop en dubbele foto verwijderd | ✅ |
| Alle blokken geldig in de editor; statische site: spel, instellingen, kaart, openingsscherm, geen horizontale scroll | ✅ |
