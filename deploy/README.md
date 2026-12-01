# Deploying Dispatch

The live demo runs on a small Linux server with Docker, behind Caddy. This folder holds what the
server needs; GitHub Actions ([`deploy.yml`](../.github/workflows/deploy.yml)) sends every push
to `main` there.

| File | On the server | What it does |
| --- | --- | --- |
| `Dockerfile` | | Builds one image: PHP 8.3 + nginx, Composer packages, the Vite build |
| `compose.yml` | `~/dispatch/compose.yml` | The app, the scheduler (nightly demo reset) and MariaDB |
| `deploy.sh` | `~/dispatch/deploy.sh` | Unpacks a push, rebuilds, checks the home page, rolls back if it fails |

## First setup

1. `mkdir -p ~/dispatch/storage && cd ~/dispatch`, copy `deploy.sh` there and make it executable.
2. Write `~/dispatch/.env` from `.env.example`: `APP_ENV=production`, `APP_DEBUG=false`, the
   site's `APP_URL`, a generated `APP_KEY`, `DB_HOST=db` and new database passwords
   (`DB_PASSWORD`, `DB_ROOT_PASSWORD`), and `DISPATCH_DEMO=true` for the public demo.
3. Make a deploy key pair. Put the public half in `~/.ssh/authorized_keys` as
   `command="/home/ubuntu/dispatch/deploy.sh",no-pty,no-port-forwarding,no-agent-forwarding,no-X11-forwarding ssh-ed25519 …`,
   and the private half in the repo's `DEPLOY_KEY` secret. Set the `DEPLOY_HOST` and
   `DEPLOY_HOST_KEY` variables.
4. Run the Deploy workflow. Then fill the paper and make your admin account:
   ```bash
   docker exec dispatch php artisan db:seed --force
   docker exec -it dispatch php artisan dispatch:make-admin you@example.com
   ```
5. Point the domain at the server and add it to Caddy: `reverse_proxy dispatch:8080`.

The storage folder must belong to the container's user (`sudo chown -R 33:33 ~/dispatch/storage`).
