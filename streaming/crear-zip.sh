#!/usr/bin/env bash
# Arma streaming-hijo.zip (para Apariencia > Temas > Añadir > Subir tema) y regenera el prototipo.
set -euo pipefail
cd "$(dirname "$0")"
for f in $(find tema/streaming-hijo -name '*.php'); do php -l "$f" >/dev/null; done
php fuentes/prototipo.php
rm -f streaming-hijo.zip
(cd tema && zip -qr ../streaming-hijo.zip streaming-hijo -x '*.DS_Store')
echo "Listo: $(pwd)/streaming-hijo.zip"
