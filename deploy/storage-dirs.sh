#!/bin/sh
# Runs when the container starts, before Laravel's start-up tasks (serversideup/php runs
# /etc/entrypoint.d/* in order). storage/ is a volume that starts empty on a new server, and
# Laravel needs these folders inside it.
set -e
cd /var/www/html/storage
mkdir -p app/public app/private framework/cache/data framework/sessions framework/views framework/testing logs
