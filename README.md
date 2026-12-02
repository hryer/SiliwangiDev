# SiliwangiDev

Company profile site and small CMS (projects, contact messages) for SiliwangiDev,
built with CodeIgniter 3 in 2017/2018. The bundled framework is now CodeIgniter
3.1.13 and the app runs on PHP 8.3.

## Run with Docker / Demo

The image listens on port 8080 and reads all settings from the environment:

| Variable | Meaning |
| --- | --- |
| `APP_URL` | Public origin incl. path prefix, e.g. `https://madlabs.tech/demo/siliwangi_dev` (used for every link, redirect and asset URL) |
| `BASE_PATH` | Path prefix only, e.g. `/demo/siliwangi_dev` (cookie path); empty at root |
| `DB_HOST` `DB_PORT` `DB_NAME` `DB_USER` `DB_PASSWORD` | MySQL connection |

```sh
docker build -t siliwangi-dev .
docker run --rm -p 8080:8080 --read-only --tmpfs /tmp \
  -e APP_URL=http://localhost:8080 -e BASE_PATH= \
  -e DB_HOST=... -e DB_PORT=3306 -e DB_NAME=... -e DB_USER=... -e DB_PASSWORD=... \
  siliwangi-dev
```

* On start the entrypoint imports `docker/seed.sql` when the database has no tables.
* `demo-reset` (inside the container) drops all tables, re-imports the seed and
  restores the uploaded project images.
* Only `/tmp` must be writable: sessions (`/tmp/ci_sessions`), uploaded project
  images (`/tmp/uploads/projects`, symlinked from `images/projects`) and Apache's
  pid/lock files live there.
* `GET /healthz` returns `ok` without touching the database.

Demo login for the CMS at `/AdminLogin`: **demo / demo1234** (the login page has a
"Fill demo login" button).

Images are built by GitHub Actions on every push to `master` and published as
`ghcr.io/hryer/siliwangi-dev-web:<git sha>` and `:main`.

## UI

Plain CSS and a little vanilla JS, no build step:

* `css/app.css` — design tokens (colour, type scale, spacing, radius, shadow as
  CSS custom properties) and every component for the public site and the CMS.
* `js/site.js` (mobile menu, project dialog) and `js/admin.js` (CMS sidebar,
  row selection, table filter/sort, delete confirmation, demo-login fill,
  image preview).
* `images/icons.svg` — SVG icon sprite, used through the `icon()` helper in
  `application/helpers/ui_helper.php`.
* `fonts/` — self-hosted Plus Jakarta Sans and JetBrains Mono (SIL OFL).

Nothing is loaded from a CDN; the Apache vhost sends a same-origin
Content-Security-Policy.

## End-to-end tests

The Playwright suite in `tests/e2e/` runs against the Docker image: every page
(200, no console errors, no failed requests, no broken images), login/logout and
protection of every CMS URL, the visitor flows (navigation, project dialog,
journal, contact form incl. validation), CMS create/edit/multi-edit/delete of
projects with image uploads, message filter/sort/pagination/delete, a mobile
pass (390x844, no horizontal overflow, menus) and a run under
`/demo/siliwangi_dev/` behind a prefix-stripping proxy like production.

```sh
# 1. database + two app containers (root and prefixed) sharing one upload volume
docker network create sd-e2e
docker run -d --name sd-db --network sd-e2e -e MYSQL_ROOT_PASSWORD=root \
  -e MYSQL_DATABASE=siliwangi -e MYSQL_USER=siliwangi -e MYSQL_PASSWORD=siliwangi mysql:8.4
docker build -t siliwangi-dev .
docker volume create sd-uploads
docker run --rm --user root --entrypoint chown -v sd-uploads:/v siliwangi-dev www-data:www-data /v
DB="-e DB_HOST=sd-db -e DB_NAME=siliwangi -e DB_USER=siliwangi -e DB_PASSWORD=siliwangi"
docker run -d --name sd-web --network sd-e2e -p 127.0.0.1:8080:8080 --read-only --tmpfs /tmp \
  -v sd-uploads:/tmp/uploads $DB -e APP_URL=http://127.0.0.1:8080 -e BASE_PATH= siliwangi-dev
docker run -d --name sd-web-prefix --network sd-e2e -p 127.0.0.1:8081:8080 --read-only --tmpfs /tmp \
  -v sd-uploads:/tmp/uploads $DB -e APP_URL=http://127.0.0.1:8082/demo/siliwangi_dev \
  -e BASE_PATH=/demo/siliwangi_dev siliwangi-dev

# 2. run the suite (Chromium headless, one worker)
cd tests/e2e
npm ci && npx playwright install chromium
BASE_URL=http://127.0.0.1:8080/ \
PREFIX_UPSTREAM=http://127.0.0.1:8081 PREFIX_PORT=8082 PREFIX_URL=http://127.0.0.1:8082/demo/siliwangi_dev/ \
RESET_CMD="docker exec sd-web demo-reset" npx playwright test
```

`PREFIX_UPSTREAM`/`PREFIX_URL` are optional (without them the prefix tests are
skipped); `RESET_CMD` restores the seed data before the run. The prefix proxy is
`tests/e2e/prefix-proxy.mjs`, started by Playwright.

`node tests/e2e/screenshots.mjs` (with `BASE_URL`, `OUT_DIR` and optionally
`RESET_CMD`) walks every page logged out and logged in and saves full-page
desktop (1440x900 @2x) and mobile (390x844 @3x) JPEGs.
