#!/bin/bash
# Arma bobalicious.zip para subir el tema (Apariencia → Temas → Subir, o por SFTP).
# Compila primero (build/ y dist/) y deja FUERA lo que solo sirve para desarrollar: node_modules, src, notas y capturas.
# Uso: npm run zip  → crea bobalicious.zip en la carpeta del tema (no se versiona; ver .gitignore).
set -euo pipefail
cd "$(dirname "$0")/.."
THEME="$(basename "$PWD")"
OUT="$PWD/$THEME.zip"

npm run build

rm -f "$OUT"
cd ..
zip -rq "$OUT" "$THEME" \
  -x "$THEME/node_modules/*" \
  -x "$THEME/src/*" \
  -x "$THEME/scripts/*" \
  -x "$THEME/.git/*" "$THEME/.gitignore" "$THEME/.distignore" \
  -x "$THEME/package.json" "$THEME/package-lock.json" \
  -x "$THEME/BRIEF.md" "$THEME/CLAUDE.md" \
  -x "$THEME/deliv*.png" \
  -x "$THEME/build/*.map" \
  -x "*.DS_Store" \
  -x "$THEME/*.zip"

echo "Listo: $OUT ($(du -h "$OUT" | cut -f1))"
