#!/bin/sh
# Builds ./dist for Netlify:
#   - copies public static assets so Netlify's CDN serves them
#   - generates _redirects that proxy everything else to the PHP backend
set -eu

echo "== WorkConnect Netlify build =="
echo "pwd: $(pwd)"
echo "assets dirs: $(ls assets 2>&1 | tr '\n' ' ')"

# Clean pasted whitespace / CR characters
BACKEND_URL="$(printf '%s' "${BACKEND_URL:-}" | tr -d ' \r\n')"

if [ -z "$BACKEND_URL" ]; then
  echo "ERROR: BACKEND_URL is empty or not set (e.g. https://workconnect.onrender.com)."
  echo "Set it in Netlify > Site configuration > Environment variables,"
  echo "and make sure netlify.toml does not define BACKEND_URL."
  exit 1
fi

case "$BACKEND_URL" in
  https://*|http://*) ;;
  *) echo "ERROR: BACKEND_URL must start with https:// (got: $BACKEND_URL)"; exit 1 ;;
esac
BACKEND_URL="${BACKEND_URL%/}"
echo "BACKEND_URL: $BACKEND_URL"

rm -rf dist
mkdir -p dist/assets

for dir in css js vendor images; do
  if [ -d "assets/$dir" ]; then
    cp -R "assets/$dir" "dist/assets/$dir"
    echo "copied assets/$dir"
  else
    echo "skip assets/$dir (not found)"
  fi
done
find dist -name '.DS_Store' -exec rm -f {} + 2>/dev/null || true

cat > dist/_redirects <<REDIRECTS
/assets/service-cover.php  ${BACKEND_URL}/assets/service-cover.php  200
/*  ${BACKEND_URL}/:splat  200
REDIRECTS

cat > dist/_headers <<'HEADERS'
/assets/*
  Cache-Control: public, max-age=604800
/assets/images/*
  Cache-Control: public, max-age=2592000
HEADERS

echo "Built dist/ -> proxying dynamic requests to $BACKEND_URL"
