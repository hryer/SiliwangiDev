#!/bin/sh
set -e

# Writable runtime dirs live on the /tmp tmpfs (root filesystem is read-only).
mkdir -p /tmp/ci_sessions /tmp/apache2 /tmp/uploads/projects

# Fresh tmpfs: put the pristine demo images in place.
if [ -z "$(ls -A /tmp/uploads/projects 2>/dev/null)" ]; then
    cp -R /opt/siliwangi/uploads/projects/. /tmp/uploads/projects/
fi

if [ -n "$DB_NAME" ] && [ "${SKIP_DB_SEED:-0}" != "1" ]; then
    php /opt/siliwangi/db-seed.php if-empty || echo "entrypoint: seeding failed, continuing" >&2
fi

exec "$@"
