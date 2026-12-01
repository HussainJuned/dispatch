#!/usr/bin/env bash
# ~/dispatch/deploy.sh on the server (copy of deploy/deploy.sh).
#
# GitHub Actions' deploy key may run only this script (forced command in ~/.ssh/authorized_keys).
# It receives the code as a .tar.gz (git archive) on stdin, swaps it into ~/dispatch/app, builds
# the image and restarts the containers, then checks the home page. If the build or the check
# fails, it puts the previous code back, rebuilds that, and fails, so the Actions run shows red.
set -euo pipefail
cd "$(dirname "$(readlink -f "$0")")"

rm -rf app.new && mkdir app.new
tar -xzf - -C app.new --no-same-owner
test -f app.new/deploy/Dockerfile || { echo "not a Dispatch build (no deploy/Dockerfile)"; exit 1; }

rm -rf app.old
if [ -d app ]; then mv app app.old; fi
mv app.new app
cp app/deploy/compose.yml compose.yml

healthy() {
  docker compose build --quiet && docker compose up -d --wait --wait-timeout 180 || return 1
  code=$(docker exec dispatch curl -s -o /dev/null -w '%{http_code}' http://localhost:8080/ || true)
  echo "home page: $code"
  [ "$code" = "200" ]
}

echo "building and starting the new version"
if healthy; then
  docker image prune -f >/dev/null 2>&1 || true
  echo "live"
  exit 0
fi

echo "the new version isn't healthy; last log lines:"
docker compose logs --tail 30 dispatch || true
if [ -d app.old ]; then
  echo "going back to the previous version"
  rm -rf app.failed && mv app app.failed && mv app.old app
  cp app/deploy/compose.yml compose.yml
  healthy || true
fi
exit 1
