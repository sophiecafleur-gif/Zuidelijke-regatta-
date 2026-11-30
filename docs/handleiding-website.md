# Handleiding: de website bijwerken

De site heeft geen WordPress. Alles wat vaak verandert staat in **één bestand: `site/instellingen.js`**. Dat pas je aan in de GitHub-website, ook op een iPad. Voor grotere tekst- of ontwerpwijzigingen: vraag het Claude.

## Instellingen aanpassen (datum, starttijd, Time-Team, mededeling, countdown, spel)

1. Ga naar de repository op github.com, branch **main** → map **site** → **instellingen.js**.
2. Tik op het **potloodje** (Edit this file).
3. Verander alleen wat tussen de aanhalingstekens staat, of `true`/`false`. Voorbeelden:
   - `starttijd: "09:00",`
   - `timeTeamLink: "https://regatta.time-team.nl/zuidelijke-regatta/2027/",`
   - `toonSpel: false,`
   - `mededeling: "Door harde wind start het programma een uur later.",`
4. Tik op **Commit changes…** en nog eens op **Commit changes**.
5. Na 1 à 2 minuten staat het op de site. Ververs de pagina.

Ging er iets mis (bijvoorbeeld een vergeten aanhalingsteken)? Dan publiceert GitHub de wijziging niet en blijft de vorige versie online. Onder **Actions** zie je een rood kruisje met uitleg in het Nederlands. Herstel het bestand en sla opnieuw op.

| Instelling | Wat het doet |
|---|---|
| `eersteDag`, `laatsteDag` | Countdown, datum onder de titel en in de footer. |
| `starttijd` | Leeg = countdown in dagen. `"09:00"` = dagen, uren, minuten en seconden. |
| `locatie`, `adres` | Tekst onder de titel en de routeknop op Locatie. |
| `routeLink` | Eigen routelink; leeg = Google Maps naar het adres. |
| `timeTeamLink` | Zet de knoppen *Programma & uitslagen* aan; leeg = “Het programma volgt”. |
| `uitslagenLink` | Alleen als de uitslagen ergens anders staan. |
| `toonCountdown`, `toonSpel` | `true` = tonen, `false` = verbergen. |
| `mededeling`, `mededelingLink` | Groene regel bovenaan elke pagina; leeg = uit. |

## Teksten, foto's of video's wijzigen
Vraag het Claude, bijvoorbeeld: *“Zet bij Bezoekers onder Toegang: de toegang is gratis.”* of *“Vervang de foto op de homepage door deze.”* (foto meesturen). Claude past de bestanden aan; na het samenvoegen op `main` staat het online.

## Countdown controleren
Zet tijdelijk een andere `eersteDag` en kijk op de site. Of vraag Claude om de site op een bepaalde datum te testen.

## Openingsscherm
Bij het openen van de site verschijnt ongeveer 3 seconden het logo met de video in de letters, met de tekst “T.S.R. Vidar presenteert”. Bezoekers zien het één keer per bezoek en kunnen het wegtikken. Wie op zijn apparaat *minder beweging* heeft ingesteld, ziet het niet. Uitzetten of de tekst aanpassen: vraag het Claude. In de WordPress-versie kan het in het blok *Openingsvideo* → zijbalk *Openingsscherm*.
