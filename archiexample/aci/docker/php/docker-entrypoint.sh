#!/usr/bin/env bash
set -euo pipefail

uid="${HOST_UID:-1000}"
gid="${HOST_GID:-1000}"

if getent group dev >/dev/null 2>&1; then
    groupmod -o -g "$gid" dev
else
    groupadd -o -g "$gid" dev
fi

if id -u dev >/dev/null 2>&1; then
    usermod -o -u "$uid" -g dev dev
else
    useradd -o -u "$uid" -g dev -m -s /bin/bash dev
fi

# php-fpm master must stay root (docker.conf logs to /proc/self/fd/2); workers use pool user=dev.
if [ "${1:-}" = 'php-fpm' ]; then
    exec php-fpm
fi

exec gosu dev "$@"
