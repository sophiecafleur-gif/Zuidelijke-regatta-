#!/usr/bin/env bash
# Zet de aangeleverde video's en foto's om naar webformaat voor het thema.
# Gebruik: tools/process-media.sh <map-met-uploads> <map-met-ruwe-clips> <uitvoermap>
set -euo pipefail
U="$1"; C="$2"; O="$3"; mkdir -p "$O"
V="-an -c:v libx264 -preset slow -pix_fmt yuv420p -movflags +faststart -profile:v high"
# Hero desktop: 1600x900, ~25 fps
ffmpeg -v error -y -i "$U/hero-desktop.mp4" -vf "scale=1600:-2" $V -crf 27 -maxrate 3M -bufsize 6M "$O/hero-desktop.mp4"
# Hero mobiel: 720x1280
ffmpeg -v error -y -i "$U/hero-mobile.mp4" -vf "scale=720:-2" $V -crf 27 -maxrate 2M -bufsize 4M "$O/hero-mobile.mp4"
# Stilstaand startbeeld (donker bovenaanzicht rond 00:06)
ffmpeg -v error -y -ss 6.0 -i "$U/hero-desktop.mp4" -frames:v 1 -vf "scale=1920:-2" -q:v 4 "$O/hero-poster-desktop.jpg"
ffmpeg -v error -y -ss 6.0 -i "$U/hero-mobile.mp4" -frames:v 1 -vf "scale=1080:-2" -q:v 4 "$O/hero-poster-mobile.jpg"
# Clip 'De wedstrijd': acht in de rietkraag + spatende haal (uit de showreel)
ffmpeg -v error -y -ss 11.6 -t 3.8 -i "$U/hero-desktop.mp4" -vf "scale=1280:-2" $V -crf 26 "$O/clip-wedstrijd.mp4"
ffmpeg -v error -y -ss 12.4 -i "$U/hero-desktop.mp4" -frames:v 1 -vf "scale=1280:-2" -q:v 4 "$O/clip-wedstrijd.jpg"
# Clip 'Bezoekers': publiek langs de baan terwijl een acht passeert
ffmpeg -v error -y -i "$C/VIDEO-2026-05-02-20-15-04 7.mp4" $V -crf 25 "$O/clip-publiek.mp4"
ffmpeg -v error -y -ss 1.0 -i "$C/VIDEO-2026-05-02-20-15-04 7.mp4" -frames:v 1 -q:v 4 "$O/clip-publiek.jpg"
# Clip 'Deelnemers': ploeg draagt de boot naar het water
ffmpeg -v error -y -i "$C/VIDEO-2026-05-02-20-15-04 6.mp4" $V -crf 25 "$O/clip-deelnemers.mp4"
ffmpeg -v error -y -ss 1.5 -i "$C/VIDEO-2026-05-02-20-15-04 6.mp4" -frames:v 1 -q:v 4 "$O/clip-deelnemers.jpg"
# Foto's: max 2000px breed, JPEG q~80
for n in IMG_8757 IMG_8893 IMG_8894 IMG_8895 IMG_8896 IMG_8897 IMG_8761; do
  ffmpeg -v error -y -i "$U/$n.jpeg" -vf "scale='min(2000,iw)':-2" -q:v 5 "$O/$n.jpg"
done
# Foto's met watermerk onderaan: alleen bovenste deel gebruiken
ffmpeg -v error -y -i "$U/IMG_8759.jpeg" -vf "crop=iw:ih*0.74:0:0,scale=2000:-2" -q:v 5 "$O/IMG_8759.jpg"
ffmpeg -v error -y -i "$U/IMG_8760.jpeg" -vf "crop=iw:ih*0.74:0:0,scale=2000:-2" -q:v 5 "$O/IMG_8760.jpg"
