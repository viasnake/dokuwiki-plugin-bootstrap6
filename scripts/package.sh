#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUT_ZIP="${1:-${ROOT_DIR}/dokuwiki-plugin-bootstrap6.zip}"

if [[ ! -d "${ROOT_DIR}/assets/icons" || -z "$(ls -A "${ROOT_DIR}/assets/icons" 2>/dev/null)" ]]; then
  echo "Error: Bundled icons missing in assets/icons/. Run 'npm run build' first." >&2
  exit 1
fi

STAGE_DIR="$(mktemp -d)"
trap 'rm -rf "${STAGE_DIR}"' EXIT

DEST="${STAGE_DIR}/bootstrap6"
mkdir -p "${DEST}/assets"

for item in LICENSE README.md plugin.info.txt script.js style.css cli.php src syntax; do
  cp -R "${ROOT_DIR}/${item}" "${DEST}/${item}"
done
cp -R "${ROOT_DIR}/assets/icons" "${DEST}/assets/icons"

rm -f "${OUT_ZIP}"
(
  cd "${STAGE_DIR}"
  if command -v zip >/dev/null 2>&1; then
    zip -qr "${OUT_ZIP}" bootstrap6
  else
    python3 -m zipfile -c "${OUT_ZIP}" bootstrap6
  fi
)
echo "Packaged ${OUT_ZIP}"
