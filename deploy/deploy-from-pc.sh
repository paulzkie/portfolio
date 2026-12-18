#!/usr/bin/env bash
# Deploy the portfolio from this PC to the Oracle Cloud server (no GitHub Actions needed).
# Does the same as .github/workflows/deploy.yml: builds the COMMITTED code (git HEAD),
# then uploads it over SSH. The server keeps its own .env and writable/ folder.
#
# Usage (Git Bash, from anywhere):  bash deploy/deploy-from-pc.sh
# Needs: git, composer, node/npm, and the deploy key at ~/.ssh/portfolio_deploy
set -euo pipefail

HOST=129.221.221.103
USER=deploy
KEY="$HOME/.ssh/portfolio_deploy"
APP_DIR=/var/www/portfolio
SITE_URL=https://portfolio.129-221-221-103.sslip.io/

REPO="$(cd "$(dirname "$0")/.." && pwd)"
BUILD="$(mktemp -d)"
trap 'rm -rf "$BUILD"' EXIT

if [ -n "$(git -C "$REPO" status --porcelain -- app src public composer.json composer.lock package.json package-lock.json)" ]; then
  echo "Note: you have uncommitted changes; only committed code (HEAD) is deployed." >&2
fi

echo "== Building $(git -C "$REPO" log -1 --format='%h %s')"
git -C "$REPO" archive HEAD | tar -x -C "$BUILD"
(cd "$BUILD" && composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader -q)
(cd "$BUILD" && npm ci --no-audit --no-fund --silent && npm run build --silent)
test -f "$BUILD/public/build/.vite/manifest.json" || test -f "$BUILD/public/build/manifest.json"

echo "== Uploading"
SSH=(ssh -i "$KEY" -o BatchMode=yes -o IdentitiesOnly=yes "$USER@$HOST")
tar -C "$BUILD" -czf - \
  --exclude=./node_modules --exclude=./src --exclude=./tests --exclude=./deploy --exclude=./.github \
  --exclude=./package.json --exclude=./package-lock.json --exclude=./vite.config.js \
  --exclude=./phpunit.xml.dist --exclude=./serve.sh --exclude=./writable --exclude='./.env*' \
  . | "${SSH[@]}" "set -e
    rm -rf ~/portfolio-release && mkdir ~/portfolio-release
    tar -xzf - -C ~/portfolio-release
    rsync -a --delete --exclude=/.env --exclude=/writable/ ~/portfolio-release/ $APP_DIR/
    rm -rf ~/portfolio-release
    restorecon -R $APP_DIR 2>/dev/null || true
    cd $APP_DIR && php spark cache:clear >/dev/null 2>&1 || true
    echo deployed"

code=$(curl -s -o /dev/null -w '%{http_code}' --max-time 20 "$SITE_URL")
echo "== $SITE_URL -> HTTP $code"
test "$code" = "200"
