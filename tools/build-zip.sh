#!/usr/bin/env bash
# Maakt dist/zuidelijke-regatta.zip van de themamap.
set -euo pipefail
cd "$(dirname "$0")/.."
mkdir -p dist
rm -f dist/zuidelijke-regatta.zip
zip -rq -X dist/zuidelijke-regatta.zip zuidelijke-regatta -x '*.DS_Store'
ls -lh dist/zuidelijke-regatta.zip
