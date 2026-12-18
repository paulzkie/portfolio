#!/usr/bin/env bash
# One-time setup of the portfolio on the Oracle Cloud "kaliham" server
# (Oracle Linux 9, aarch64, SELinux enforcing, Caddy already serving kaliham.app).
#
# Everything is free: Oracle AppStream packages, Let's Encrypt via Caddy, sslip.io hostname.
# Safe to re-run. It only ADDS a Caddy site block (after a backup + validate) and never
# restarts Caddy, so kaliham.app keeps running.
#
# Run as the opc user:  bash oracle-linux-setup.sh /tmp/portfolio-db.sql "<deploy public key>"
set -euo pipefail

DB_DUMP="${1:?path to portfolio-db.sql}"
DEPLOY_PUBKEY="${2:?deploy public key (ssh-ed25519 ...)}"
APP_DIR=/var/www/portfolio
SITE_HOST=portfolio.129-221-221-103.sslip.io
FPM_SOCK=/run/php-fpm/portfolio.sock

echo "== 1. Packages (PHP 8.4-FPM, MariaDB 10.11 from Oracle AppStream)"
sudo dnf -y -q module reset php mariadb >/dev/null 2>&1 || true
sudo dnf -y -q module enable php:8.4 mariadb:10.11
sudo dnf -y -q install php-fpm php-cli php-intl php-mbstring php-mysqlnd php-xml php-opcache mariadb-server rsync policycoreutils-python-utils

echo "== 2. Deploy user and app folder"
id deploy >/dev/null 2>&1 || sudo useradd -m -s /bin/bash deploy
sudo usermod -aG apache deploy
sudo install -d -m 700 -o deploy -g deploy /home/deploy/.ssh
echo "$DEPLOY_PUBKEY" | sudo tee /home/deploy/.ssh/authorized_keys >/dev/null
sudo chown deploy:deploy /home/deploy/.ssh/authorized_keys
sudo chmod 600 /home/deploy/.ssh/authorized_keys
sudo install -d -m 2775 -o deploy -g apache "$APP_DIR"
for d in cache logs session uploads debugbar; do sudo install -d -m 2775 -o deploy -g apache "$APP_DIR/writable/$d"; done

echo "== 3. SELinux labels (read-only code, writable/ read-write)"
sudo semanage fcontext -a -t httpd_sys_rw_content_t "$APP_DIR/writable(/.*)?" 2>/dev/null \
  || sudo semanage fcontext -m -t httpd_sys_rw_content_t "$APP_DIR/writable(/.*)?"
sudo restorecon -R /var/www

echo "== 4. PHP-FPM pool just for the portfolio (small footprint)"
sudo tee /etc/php-fpm.d/portfolio.conf >/dev/null <<EOF
[portfolio]
user = apache
group = apache
listen = $FPM_SOCK
listen.owner = caddy
listen.group = caddy
listen.mode = 0660
pm = ondemand
pm.max_children = 5
pm.process_idle_timeout = 30s
php_admin_value[upload_max_filesize] = 8M
php_admin_value[post_max_size] = 8M
EOF
sudo systemctl enable --now php-fpm
sudo systemctl reload php-fpm

echo "== 5. MariaDB, database and passwordless socket login for PHP"
sudo systemctl enable --now mariadb
sudo mariadb < "$DB_DUMP"
# PHP-FPM runs as "apache"; unix_socket auth means no database password exists to leak
sudo mariadb -e "CREATE USER IF NOT EXISTS 'apache'@'localhost' IDENTIFIED VIA unix_socket;
  GRANT SELECT, INSERT, UPDATE, DELETE ON portfolio.* TO 'apache'@'localhost'; FLUSH PRIVILEGES;"
rm -f "$DB_DUMP"

echo "== 6. Production .env (created once; deploys never touch it)"
if ! sudo test -f "$APP_DIR/.env"; then
  KEY="hex2bin:$(openssl rand -hex 32)"
  sudo tee "$APP_DIR/.env" >/dev/null <<EOF
CI_ENVIRONMENT = production
app.baseURL = 'https://$SITE_HOST/'
app.forceGlobalSecureRequests = true

database.default.hostname = localhost
database.default.database = portfolio
database.default.username = apache
database.default.password =
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306

app.sessionDriver = 'CodeIgniter\Session\Handlers\FileHandler'
app.sessionCookieName = 'portfolio_session'
app.sessionExpiration = 7200
app.sessionSavePath = null
app.cookieSecure = true
app.cookieHttpOnly = true
app.cookieSameSite = 'Lax'

encryption.key = $KEY
EOF
  sudo chown deploy:apache "$APP_DIR/.env"
  sudo chmod 640 "$APP_DIR/.env"
  sudo restorecon "$APP_DIR/.env"
fi

echo "== 7. Caddy site block (backup, append, validate, reload)"
if ! sudo grep -q "^$SITE_HOST" /etc/caddy/Caddyfile; then
  sudo cp -a /etc/caddy/Caddyfile "/etc/caddy/Caddyfile.before-portfolio-$(date +%Y%m%d-%H%M%S)"
  sudo tee -a /etc/caddy/Caddyfile >/dev/null <<EOF

# Portfolio (CodeIgniter 4). To add your own domain later, put it before the {:
#   $SITE_HOST, portfolio.paulzkiesite.xyz {
$SITE_HOST {
	root * $APP_DIR/public
	encode zstd gzip
	@assets path /build/assets/*
	header @assets Cache-Control "public, max-age=31536000, immutable"
	header {
		X-Content-Type-Options "nosniff"
		X-Frame-Options "SAMEORIGIN"
		Referrer-Policy "strict-origin-when-cross-origin"
		-Server
	}
	php_fastcgi unix/$FPM_SOCK
	file_server
}
EOF
fi
if sudo caddy validate --config /etc/caddy/Caddyfile --adapter caddyfile >/dev/null 2>&1; then
  sudo systemctl reload caddy
  echo "Caddy reloaded"
else
  echo "Caddy config INVALID - restoring backup, kaliham untouched" >&2
  latest=$(ls -t /etc/caddy/Caddyfile.before-portfolio-* | head -1)
  sudo cp -a "$latest" /etc/caddy/Caddyfile
  exit 1
fi

echo "== Done. Next: GitHub secrets + first deploy, then https://$SITE_HOST/"
