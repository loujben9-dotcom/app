#!/bin/sh
set -eu

port="${PORT:-80}"

find /etc/apache2/mods-enabled -maxdepth 1 \
  \( -name 'mpm_*.load' -o -name 'mpm_*.conf' \) \
  ! -name 'mpm_prefork.load' ! -name 'mpm_prefork.conf' -delete
a2enmod mpm_prefork
apache2ctl -M

case "$port" in
  ''|*[!0-9]*)
    printf '%s\n' 'PORT must be a numeric TCP port.' >&2
    exit 1
    ;;
esac

if [ "$port" -lt 1 ] || [ "$port" -gt 65535 ]; then
  printf '%s\n' 'PORT must be between 1 and 65535.' >&2
  exit 1
fi

if [ "$port" -ne 80 ]; then
  sed -i "s/^Listen 80$/Listen ${port}/" /etc/apache2/ports.conf
  sed -i "s|<VirtualHost \*:80>|<VirtualHost *:${port}>|" /etc/apache2/sites-available/000-default.conf
fi

exec /usr/local/bin/docker-entrypoint.sh "$@"
