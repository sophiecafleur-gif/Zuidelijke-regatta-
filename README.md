# Zuidelijke Regatta — website

Website voor de Zuidelijke Regatta, de studentenroeiwedstrijd van T.S.R. Vidar op 1 & 2 mei 2027 op de Watersportbaan Tilburg.

## Website zonder WordPress (gekozen route)

| Wat | Waar |
|---|---|
| De complete website | [`site/`](site/) |
| Instellingen voor het bestuur | [`site/instellingen.js`](site/instellingen.js) |
| Online zetten met GitHub Pages + eigen domein | [`docs/website-online-zetten.md`](docs/website-online-zetten.md) |
| Handleiding bijwerken | [`docs/handleiding-website.md`](docs/handleiding-website.md) |
| Automatische publicatie | [`.github/workflows/pages.yml`](.github/workflows/pages.yml) |

## WordPress-thema (bron van het ontwerp, en alternatief als jullie later toch WordPress willen)

| Wat | Waar |
|---|---|
| Installeerbaar thema (ZIP) | [`dist/zuidelijke-regatta.zip`](dist/zuidelijke-regatta.zip) |
| Bronbestanden van het thema | [`zuidelijke-regatta/`](zuidelijke-regatta/) |
| Mediabestanden (video's, startbeelden, foto's) | [`zuidelijke-regatta/assets/media/`](zuidelijke-regatta/assets/media/) |
| Pagina's als blokpatronen | [`zuidelijke-regatta/patterns/`](zuidelijke-regatta/patterns/) (`page-*.php`) |
| Installatie voor de beheerder | [`docs/installatie-beheerder.md`](docs/installatie-beheerder.md) |
| Handleiding voor het bestuur | [`docs/handleiding-bestuur.md`](docs/handleiding-bestuur.md) |
| Nog aan te leveren informatie | [`docs/ontbrekende-informatie.md`](docs/ontbrekende-informatie.md) |
| Testverslag | [`docs/testverslag.md`](docs/testverslag.md) |

## Kort
1. Upload de ZIP via Weergave → Thema's → Nieuw thema → Thema uploaden, en activeer het thema.
2. Dashboard → **Zuidelijke Regatta** → *Pagina's, menu en media installeren*.
3. Vul daar ook de wedstrijdgegevens in (starttijd, Time-Team-link, countdown/spel aan of uit).

## Opbouw van het thema
- `theme.json`: kleuren (#F8F7F3, #191919, #004225), lettertypes (Barlow Condensed, Instrument Sans; lokaal meegeleverd), ruimtes.
- `inc/settings.php`: de gedeelde instellingenpagina (datum, starttijd, locatie, links, zichtbaarheid).
- `blocks/`: eigen blokken zonder bouwstap: Openingsvideo, Korte clip, Countdown, Roeispel, Wedstrijdgegevens, Wedstrijdlink, Wedstrijdmededeling.
- `assets/js/`: video's en clips (`media.js`), countdown (`countdown.js`), roeispel (`game.js`).
- `inc/setup.php`: inrichting in één klik (ook als `wp zr setup`).
- `tools/process-media.sh`: zet de ruwe video's en foto's om naar webformaat. `tools/build-zip.sh`: maakt de ZIP.

De ruwe telefoonclips (`VIDEO-2026-05-02-*.mp4`) staan in de hoofdmap als bronmateriaal.
