# One-time server setup (Oracle Cloud)

Everything here is free: Oracle Cloud Always Free, open-source packages, Let's Encrypt
certificates through Caddy, the Cloudflare free plan, and GitHub Actions' free minutes.
Do these steps once. After that, every push to `main` deploys automatically.

Commands assume an **Ubuntu** image. Oracle Linux notes are given where they differ.
Replace `portfolio.paulzkiesite.xyz` if you pick another subdomain.

## 0. Check you have room (stay inside Always Free)

```bash
free -h      # memory: PHP-FPM + MariaDB need roughly 300-500 MB more
df -h /      # disk: the site is ~30 MB plus the database
```

If memory is tight on a 1 GB AMD micro instance, use MariaDB (lighter than MySQL) and keep
PHP-FPM at a few workers (step 1). Don't upgrade the shape: that is what costs money.

## 1. Install PHP 8.4 (FPM) and MariaDB

```bash
sudo add-apt-repository -y ppa:ondrej/php     # free PPA with current PHP versions
sudo apt update
sudo apt install -y php8.4-fpm php8.4-cli php8.4-intl php8.4-mbstring php8.4-mysql php8.4-curl php8.4-xml rsync mariadb-server
sudo systemctl enable --now php8.4-fpm mariadb
```

Small instance? In `/etc/php/8.4/fpm/pool.d/www.conf` set `pm = ondemand` and
`pm.max_children = 4`, then `sudo systemctl restart php8.4-fpm`.

Oracle Linux: `sudo dnf install -y php-fpm php-cli php-intl php-mbstring php-mysqlnd php-xml rsync mariadb-server`
(enable the Remi repo for PHP 8.4), and the FPM socket is `/run/php-fpm/www.sock`.

## 2. Deploy user and folder

```bash
sudo adduser --disabled-password --gecos "" deploy
sudo mkdir -p /var/www/portfolio
sudo chown deploy:www-data /var/www/portfolio
sudo chmod 2775 /var/www/portfolio
```

## 3. Database

On your PC, export the **current** local database (it has the new skills list), from PowerShell:

```powershell
C:\wamp64\bin\mysql\mysql8.4.7\bin\mysqldump.exe -u root --databases portfolio --single-transaction --result-file="$env:USERPROFILE\Downloads\portfolio-db.sql"
scp "$env:USERPROFILE\Downloads\portfolio-db.sql" ubuntu@<server>:/tmp/
```

On the server:

```bash
sudo mysql < /tmp/portfolio-db.sql
sudo mysql -e "CREATE USER 'portfolio'@'localhost' IDENTIFIED BY '<long-random-password>';
  GRANT SELECT, INSERT, UPDATE, DELETE ON portfolio.* TO 'portfolio'@'localhost'; FLUSH PRIVILEGES;"
rm /tmp/portfolio-db.sql
```

## 4. Production .env (on the server only)

```bash
sudo -u deploy cp /dev/null /var/www/portfolio/.env
sudo -u deploy nano /var/www/portfolio/.env      # paste deploy/env.production.example, fill in the values
sudo chmod 640 /var/www/portfolio/.env && sudo chgrp www-data /var/www/portfolio/.env
```

Generate the encryption key after the first deploy (step 8):
`cd /var/www/portfolio && php spark key:generate --show`, then paste it into `.env`.

## 5. Writable folder

```bash
sudo -u deploy mkdir -p /var/www/portfolio/writable/{cache,logs,session,uploads,debugbar}
sudo chgrp -R www-data /var/www/portfolio/writable
sudo chmod -R 2775 /var/www/portfolio/writable
```

## 6. Caddy and DNS

1. Add the block from `deploy/Caddyfile.example` to `/etc/caddy/Caddyfile`, check the
   `php_fastcgi` socket path, then `sudo caddy validate --config /etc/caddy/Caddyfile && sudo systemctl reload caddy`.
2. Cloudflare (free plan): add an **A** record `portfolio` pointing to the server's public IP.
   Start with **DNS only** (grey cloud) so Caddy can get its certificate. If you turn the proxy on
   later, set SSL/TLS mode to **Full (strict)**.
3. Ports 80 and 443 must be open in the instance's security list and firewall (they already are
   if your other Caddy sites work).

## 7. Deploy key and GitHub secrets

On your PC (PowerShell), make a key used only for deploys:

```powershell
ssh-keygen -t ed25519 -C "github-actions-portfolio" -f "$env:USERPROFILE\.ssh\portfolio_deploy" -N '""'
```

Add the **public** key to the server:

```bash
sudo -u deploy mkdir -p /home/deploy/.ssh
echo "<contents of portfolio_deploy.pub>" | sudo -u deploy tee -a /home/deploy/.ssh/authorized_keys
sudo chmod 700 /home/deploy/.ssh && sudo chmod 600 /home/deploy/.ssh/authorized_keys
```

In the GitHub repo: **Settings > Secrets and variables > Actions > New repository secret**:

| Secret | Value |
|---|---|
| `OCI_HOST` | server public IP |
| `OCI_USER` | `deploy` |
| `OCI_SSH_KEY` | contents of `portfolio_deploy` (the private key file) |
| `OCI_KNOWN_HOSTS` | output of `ssh-keyscan -H <server-ip>` |
| `DEPLOY_PATH` | `/var/www/portfolio` |

Then on the **Variables** tab:

| Variable | Value |
|---|---|
| `DEPLOY_ENABLED` | `true` (deploys are skipped until this is set) |
| `SITE_URL` | `https://portfolio.paulzkiesite.xyz/` (optional: each deploy checks the site answers 200) |

## 8. First deploy

GitHub > **Actions > Deploy to Oracle Cloud > Run workflow**. When it's green, open the site.
From then on, every push to `main` deploys.

## Notes

- Deploys update code only. The database, `.env` and `writable/` stay as they are.
- To refresh the About skills after editing `app/Database/Seeds/SkillSeeder.php`, run on the server:
  `cd /var/www/portfolio && php spark db:seed SkillSeeder` (needs a DB user with `CREATE`/`DROP`
  for `TRUNCATE`; or run it as `sudo mysql`-level user once).

## Live setup (December 2026)

- Server: Oracle Cloud "kaliham" box, 129.221.221.103 (Oracle Linux 9, aarch64), set up with
  `deploy/oracle-linux-setup.sh`.
- **https://portfolio.paulzkiesite.xyz** goes through a **Cloudflare Tunnel** named `portfolio`
  (service `cloudflared-portfolio`, config `/etc/cloudflared/portfolio.yml`). Cloudflare does
  HTTPS; the tunnel hands requests to Caddy's `http://portfolio.paulzkiesite.xyz` block on
  localhost, which only accepts tunnel traffic, redirects `http://` visitors to `https://`, and
  sets `HTTPS=on` for PHP so `app.forceGlobalSecureRequests` doesn't loop.
- `https://portfolio.129-221-221-103.sslip.io` also works (Caddy's own Let's Encrypt cert).
- Deploy: `bash deploy/deploy-from-pc.sh` while GitHub Actions is blocked for the account;
  afterwards set the repo variable `DEPLOY_ENABLED=true`.
