# Handleiding voor het bestuur

Zo houd je de site van de Zuidelijke Regatta zelf bij. Je hebt alleen de gewone WordPress-editor nodig: geen code, geen betaalde plugins.

Log in via `https://<jullie-domein>/wp-admin`.

## 1. Eén plek voor de wedstrijdgegevens

**Dashboard → Zuidelijke Regatta** (vlaggetje in het linkermenu, ook bovenin de zwarte balk: *Regatta-instellingen*).

Wat je hier invult, verschijnt automatisch op alle plekken waar het nodig is: onder de titel in de openingsvideo, in de countdown, in de footer, en bij de knoppen naar Time-Team en de route.

| Veld | Wat het doet |
|---|---|
| Eerste wedstrijddag / Laatste wedstrijddag | De countdown telt af naar de eerste dag (tijdzone Amsterdam). Na de laatste dag toont de site “verreden” en de uitslagen. |
| Officiële starttijd eerste race | **Leeg laten** tot de tijd officieel is: dan toont de countdown alleen het aantal dagen. Vul je bijv. `09:00` in, dan telt hij af in dagen, uren, minuten en seconden. |
| Locatie / Navigatieadres | Komt onder de titel en bij de routeknop op Locatie & bereikbaarheid. |
| Eigen routelink | Optioneel. Leeg = automatisch een Google Maps-route naar het navigatieadres. |
| Time-Team: programma & loting | Plak hier de editiepagina op Time-Team zodra die bestaat. Pas dan verschijnt overal de knop **Programma & uitslagen** (homepage, Wedstrijd, Deelnemers, Bezoekers). Zolang het leeg is, staat er “Het programma volgt”. |
| Uitslagen | Alleen invullen als de uitslagen op een andere pagina staan. Deze link blijft na het weekend staan. |
| Countdown / Roeispel | Vinkje weg = verbergen. De pagina's zelf hoef je daarvoor niet aan te passen. |
| Wedstrijdmededeling | Korte regel bovenaan elke pagina (bijv. bij harde wind of vertraging). Zet *Tonen* aan en sla op; vinkje weg om hem weer te verbergen. |

Klik op **Opslaan**.

### Countdown controleren
Onderaan dezelfde pagina staan links als *Eerste wedstrijddag, 07:30* en *De dag na de wedstrijd*. Die openen de homepage alsof het dat moment is. Dat zie alleen jij, als ingelogde redacteur.

## 2. Teksten, links en downloads aanpassen

**Pagina's → Alle pagina's** → klik op de pagina (Home, Wedstrijd, Deelnemers, Bezoekers, Locatie & bereikbaarheid).

- Klik in een tekst en typ. Links maak je met `Ctrl/Cmd + K`.
- Een status als “Het programma volgt.” vervang je door de echte tekst zodra je die hebt. Zo'n status heeft een klein groen vierkantje ervoor.
- **Download toevoegen** (wedstrijdbepalingen, baankaart, plattegrond): klik op het `+`-icoon → blok **Bestand** → upload de PDF. Zet hem onder de juiste rij.
- **Plattegrond**: `+` → **Afbeelding** → upload, en zet in het bijschrift wat waar is (bezoekers, deelnemers, botenwagens).
- Klik rechtsboven op **Bijwerken**. Op de site zie je het meteen.

Tip: met **Lijstweergave** (icoon met drie streepjes linksboven) zie je alle blokken van de pagina en kun je ze verslepen.

## 3. Video en foto's vervangen

### Openingsvideo
1. Open de pagina **Home** en klik op de video bovenaan (blok *Openingsvideo*).
2. In de rechterzijbalk, onder **Video**: *Vervangen* bij “Video desktop” en/of “Video mobiel”.
3. Onder **Stilstaand startbeeld**: het beeld dat zichtbaar is voordat de video speelt, en dat blijft staan bij bezoekers die “minder beweging” hebben ingesteld.
4. *Terug naar standaard* zet de meegeleverde video terug.

Gebruik MP4's zonder geluid van hooguit ongeveer 8 MB (desktop liggend, mobiel staand). Je kunt een video verkleinen met bijvoorbeeld HandBrake (gratis), preset *Web → 1080p*, geluid uit.

### Korte clips
Klik op een clip → rechterzijbalk: video, stilstaand beeld, verhouding en een korte beschrijving voor schermlezers. Clips laden pas als bezoekers ernaartoe scrollen.

### Foto's
Klik op de foto → **Vervangen** in de werkbalk. Vul ook de *alternatieve tekst* in (wat staat erop?).
De grote foto van de locatie op de homepage is een *Omslag*-blok: klik erop → **Vervangen**.

## 4. Het roeispel verplaatsen, verbergen of terugzetten

- **Verbergen**: Dashboard → Zuidelijke Regatta → vinkje *Roeispel* weg → Opslaan.
- **Verplaatsen**: open Home, klik op het spel en gebruik de pijltjes ↑ ↓ in de werkbalk, of sleep het in de Lijstweergave.
- **Titel of uitleg aanpassen**: klik in de tekst van het blok. De tekst op de startknop staat in de rechterzijbalk.
- **Weer toevoegen** als je het per ongeluk hebt verwijderd: `+` → zoek “Roeispel”.

## 5. Menu, footer, contact, socials en partners

**Weergave → Editor**:
- **Navigatie**: het hoofdmenu (Wedstrijd · Deelnemers · Bezoekers · Locatie).
- **Patronen → Footer**: contactgegevens, Instagram en andere socials, partners en het logo.
  - Logo: klik op het logo-blok → *Vervangen*. Dit logo is ook het sitelogo van WordPress. Het pictogram in het browsertabblad (de kompasroos) wijzig je onder **Instellingen → Algemeen → Sitepictogram**.
  - Social toevoegen: klik op het Instagram-icoon → `+` → kies bijv. LinkedIn of YouTube → plak de link.
  - Partners: vervang “De partners van 2027 volgen.” door tekst, of voeg een *Galerij* met logo's toe.
- Klik op **Opslaan**.

## 6. Nieuwe pagina in dezelfde stijl
**Pagina's → Nieuwe pagina** → `+` → tabblad **Patronen** → categorie *Zuidelijke Regatta*. Daar staan alle onderdelen (openingsvideo, praktische links met countdown, foto tot de rand, clip, locatieband, roeispel) en de vijf complete pagina's.

## 7. Iets misgegaan?
Elke pagina bewaart **revisies**: open de pagina → rechterzijbalk *Pagina* → *Revisies* → vorige versie terugzetten.
