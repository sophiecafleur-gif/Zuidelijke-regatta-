# De website online zetten (zonder WordPress)

De site staat kant-en-klaar in de map `site/` van deze repository. GitHub Pages zet hem gratis online. Bij elke wijziging op de branch `main` werkt GitHub de site binnen 1 à 2 minuten automatisch bij.

## Eenmalig instellen (±15 minuten, door wie de GitHub-repository beheert)

### 1. Deze versie op `main` zetten
Het werk staat nu op de branch `claude/jolly-curie-kevkrl`. Zet het op `main` met een pull request:
**Pull requests → New pull request → base: `main`, compare: `claude/jolly-curie-kevkrl` → Create → Merge.**
(Claude kan de pull request ook voor je aanmaken.)

### 2. GitHub Pages aanzetten
GitHub Pages werkt gratis voor **openbare** repositories. Deze repository is nu **privé**. Kies één van twee:
- **Repository openbaar maken.** Gratis. Iedereen kan dan ook de bronbestanden zien: documentatie, ruwe clips en foto's. *Settings → General → Danger Zone → Change visibility → Public.*
- **Privé houden met GitHub Pro.** Ongeveer $4 per maand. Hiermee werkt Pages ook voor privé-repositories.

Daarna: **Settings → Pages → Build and deployment → Source: GitHub Actions.**

### 3. Eerste publicatie
Ga naar **Actions → Website publiceren → Run workflow**. Na afloop staat de site op `https://sophiecafleur-gif.github.io/Zuidelijke-regatta-/`. Bekijk hem daar eerst.

### 4. Eigen domein koppelen
1. **Settings → Pages → Custom domain**: vul het domein in, bijv. `www.zuidelijkeregatta.nl` → Save.
2. Bij de domeinbeheerder (DNS):
   - voor `www.…`: een **CNAME**-record `www` → `sophiecafleur-gif.github.io`
   - voor het kale domein (zonder www): vier **A**-records naar `185.199.108.153`, `185.199.109.153`, `185.199.110.153`, `185.199.111.153`
3. Wacht tot GitHub het domein heeft gecontroleerd (minuten tot een paar uur) en zet **Enforce HTTPS** aan.
4. Verwijs het oude Canva-adres door of haal het weg.

Wijzigingen aan DNS en hosting doet de beheerder zelf.
