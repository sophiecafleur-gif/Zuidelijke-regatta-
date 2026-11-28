# Zuidelijke Regatta

Website for the Zuidelijke Regatta, the rowing regatta of T.S.R. Vidar.

The site is static HTML, CSS and JS in `site/`. There is no build step.

```
cd site && python3 -m http.server 8000   # then open http://localhost:8000
```

## Still to fill in

Placeholders appear on the page in gold italics, e.g. `[DATUM]`, `[LOCATIE]`, `[AFSTAND]`, `[DEADLINE]`, `[BEDRAG]`, `[ADRES]`, `[PARTNER]`.

- `site/index.html`: search for `class="ph"` to find every placeholder (both NL and EN versions).
- `site/assets/js/main.js`: set `RACE_DATE` (countdown), `FIELDS` (events) and replace the sample `RESULTS` with real results.
- `site/assets/js/main.js`: the course-map pins (`PINS`) and their texts.

## Structure

- `assets/css/style.css`: brand tokens (green #004225, gold #DAA520, blue #2B3A67, white) and all styles
- `assets/js/main.js`: intro, hero clips, countdown, NL/EN toggle, course map, events, results, gallery, contact
- `assets/js/game.js`: the rowing mini game
- `assets/img`, `assets/video`: logo (transparent and mask), photo, clips and posters
