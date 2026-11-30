# Installatie voor de beheerder

Het thema is een standaard WordPress-blokthema. Het heeft geen extra plugins nodig.

**Vereisten:** WordPress 6.6 of nieuwer (getest op 7.1.5), PHP 7.4 of nieuwer, uploadlimiet van minimaal 20 MB (het thema-ZIP is ±18 MB door de video's).

## Stap 1 — Eerst op een testomgeving

Gebruik een testomgeving (staging) voordat je iets op het eigen domein zet. Opties:
- de *staging*-functie van jullie hoster (bij de meeste Nederlandse hosters één klik in het controlepaneel), of
- een tijdelijk subdomein, bijv. `test.<jullie-domein>`, met een verse WordPress-installatie, of
- lokaal met *WordPress Studio* of *LocalWP* (gratis).

Zet op de testsite **Instellingen → Lezen → Zoekmachines ontmoedigen** aan.

## Stap 2 — Thema installeren

1. **Weergave → Thema's → Nieuw thema → Thema uploaden**.
2. Kies `dist/zuidelijke-regatta.zip` → **Nu installeren** → **Activeren**.

Te groot voor de uploadlimiet? Pak de ZIP uit en zet de map `zuidelijke-regatta` via SFTP in `wp-content/themes/`. Activeer hem daarna onder Weergave → Thema's.

## Stap 3 — Pagina's, menu en media in één klik

**Dashboard → Zuidelijke Regatta** → onderaan **Pagina's, menu en media installeren**.

Dit doet in één keer:
- de video's en foto's in de **Mediabibliotheek** zetten (21 bestanden, inclusief logo en sitepictogram),
- de vijf pagina's aanmaken met alle teksten: Home, Wedstrijd, Deelnemers, Bezoekers, Locatie & bereikbaarheid (slugs `home`, `wedstrijd`, `deelnemers`, `bezoekers`, `locatie`),
- het **Hoofdmenu** maken (Wedstrijd · Deelnemers · Bezoekers · Locatie),
- Home instellen als voorpagina, de tijdzone op Europe/Amsterdam zetten (als die nog op UTC stond) en mooie permalinks (`/%postname%/`) aanzetten als die nog uit stonden.

Bestaande pagina's met dezelfde slug blijven ongemoeid. Opnieuw uitvoeren met *overschrijven* zet de standaardteksten terug; WordPress bewaart dan een revisie van de oude versie.

Met WP-CLI kan het ook: `wp zr setup` (of `wp zr setup --overwrite`).

### Handmatig, zonder de knop
1. Upload de bestanden (ook het logo en pictogram) uit `zuidelijke-regatta/assets/media/` via **Media → Nieuw bestand**.
2. Maak per pagina een nieuwe pagina aan met de titel en slug uit de tabel hieronder.
3. Klik in de lege pagina op `+` → **Patronen** → categorie *Zuidelijke Regatta – complete pagina's* → kies het bijbehorende patroon → **Publiceren**.
4. Vervang in de video- en fotoblokken desgewenst de thema-bestanden door die uit de Mediabibliotheek (zijbalk → *Vervangen*). Zonder deze stap werkt alles ook: de blokken gebruiken dan de bestanden uit het thema.
5. **Instellingen → Lezen**: *Een statische pagina* → Homepage = Home. **Instellingen → Permalinks**: *Berichtnaam*.
6. **Weergave → Editor → Navigatie**: maak het menu met de vier pagina's.

| Pagina | Slug | Patroon |
|---|---|---|
| Home | `home` | Complete pagina: Home |
| Wedstrijd | `wedstrijd` | Complete pagina: Wedstrijd |
| Deelnemers | `deelnemers` | Complete pagina: Deelnemers |
| Bezoekers | `bezoekers` | Complete pagina: Bezoekers |
| Locatie & bereikbaarheid | `locatie` | Complete pagina: Locatie & bereikbaarheid |

## Stap 4 — Controleren op de testsite
- Homepage op desktop en telefoon: video, pauzeknop, de drie links, de countdown, het roeispel.
- Dashboard → Zuidelijke Regatta → de links onder *Countdown controleren*.
- Vul tijdelijk een Time-Team-link in en kijk of de knop *Programma & uitslagen* verschijnt; maak hem daarna weer leeg.
- Bestuursleden een account geven: **Gebruikers → Nieuwe gebruiker**, rol **Redacteur**. Redacteuren kunnen pagina's én de regatta-instellingen bewerken. Alleen beheerders kunnen het menu, de footer en het thema aanpassen.

## Stap 5 — Live op het eigen domein

De hosting- en DNS-wijzigingen doe je zelf; het thema vraagt daar niets bijzonders voor. Twee gangbare routes:

**A. De testsite kopiëren naar het domein (aanbevolen).**
Gebruik de *staging → live*-functie van de hoster, of een migratieplugin (bijv. *All-in-One WP Migration* of *Duplicator*): export van de testsite → import op de WordPress-installatie op het eigen domein. De plugin past de URL's aan.

**B. Opnieuw installeren op het domein.**
Installeer WordPress op het domein, herhaal stap 2 en 3 en neem de tekstwijzigingen van de testsite over (of exporteer ze via **Extra → Exporteren → Pagina's** en importeer ze met **Extra → Importeren → WordPress**).

Daarna:
1. Zorg dat HTTPS aanstaat (Let's Encrypt-certificaat bij de hoster).
2. **Instellingen → Algemeen**: WordPress-adres en site-adres = `https://<jullie-domein>`.
3. **Instellingen → Lezen**: *Zoekmachines ontmoedigen* **uit**.
4. **Instellingen → Permalinks**: één keer op *Wijzigingen opslaan* klikken.
5. Loop de homepage en de vier pagina's na op telefoon en desktop.

Gebruikt de oude Canva-site nu dit domein of subdomein? Laat dan na de overstap de DNS-verwijzing naar Canva weghalen of naar de nieuwe hosting wijzen.

## Technische notities
- Lettertypes (Barlow Condensed, Instrument Sans) staan in het thema zelf; er gaat geen verkeer naar Google Fonts.
- Er worden geen cookies of externe diensten gebruikt. Het spel bewaart alleen het persoonlijke record in de browser van de bezoeker (localStorage).
- De countdown rekent altijd in Europe/Amsterdam, ongeacht de tijdzone van de server of bezoeker.
- Video's: H.264 MP4 zonder geluid, `muted playsinline`, laden pas als ze nodig zijn.
- Bronbestanden: `zuidelijke-regatta/` in deze repository. Mediabewerking: `tools/process-media.sh`. ZIP opnieuw maken: `tools/build-zip.sh`.
