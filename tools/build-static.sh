#!/usr/bin/env bash
# Bouwt site/ opnieuw vanuit een draaiende WordPress-installatie met het thema (alleen nodig bij grotere
# tekst- of ontwerpwijzigingen). site/instellingen.js van het bestuur blijft behouden.
# Gebruik: tools/build-static.sh http://localhost:8080
set -euo pipefail
cd "$(dirname "$0")/.."
WP="${1:-http://localhost:8080}"
KEEP=$(mktemp); [ -f site/instellingen.js ] && cp site/instellingen.js "$KEEP" || cp static-src/instellingen.js "$KEEP"
rm -rf site
python3 tools/export-static.py site "$WP"
cp static-src/settings.js site/settings.js
cp "$KEEP" site/instellingen.js; rm -f "$KEEP"
touch site/.nojekyll
node tools/check-instellingen.js site/instellingen.js
du -sh site
