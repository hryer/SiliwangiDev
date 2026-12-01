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
