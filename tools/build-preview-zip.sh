#!/usr/bin/env bash
# Maakt dist/zuidelijke-regatta-preview.zip: hetzelfde thema met lichtere video's en foto's (±5 MB),
# bedoeld om snel te bekijken in WordPress Playground of op een tablet.
set -euo pipefail
cd "$(dirname "$0")/.."
T=$(mktemp -d); cp -r zuidelijke-regatta "$T/"; M="$T/zuidelijke-regatta/assets/media"; O=zuidelijke-regatta/assets/media
V="-an -c:v libx264 -preset slow -pix_fmt yuv420p -movflags +faststart"
ffmpeg -v error -y -i $O/hero-desktop.mp4 -vf scale=1024:-2 $V -crf 33 $M/hero-desktop.mp4
ffmpeg -v error -y -i $O/hero-mobile.mp4 -vf scale=480:-2 $V -crf 33 $M/hero-mobile.mp4
for c in clip-wedstrijd clip-publiek clip-deelnemers; do ffmpeg -v error -y -i $O/$c.mp4 -vf "scale='min(854,iw)':-2" $V -crf 32 $M/$c.mp4; done
for f in $O/*.jpg; do ffmpeg -v error -y -i "$f" -vf "scale='min(1400,iw)':-2" -q:v 9 "$M/$(basename "$f")"; done
rm -f $M/IMG_8759.jpg $M/IMG_8760.jpg $M/IMG_8897.jpg
mkdir -p dist; rm -f dist/zuidelijke-regatta-preview.zip
(cd "$T" && zip -rq -9 -X - zuidelijke-regatta) > dist/zuidelijke-regatta-preview.zip
rm -rf "$T"; ls -lh dist/zuidelijke-regatta-preview.zip
