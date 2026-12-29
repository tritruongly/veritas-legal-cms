#!/usr/bin/env bash
# Cài hoặc cập nhật veritaslegalvn.com. Chạy bằng root, chạy lại nhiều lần được.
# Chỉ tạo file riêng của site này, không sửa cấu hình của site khác.
set -euo pipefail
cd /

DOMAIN=veritaslegalvn.com
REPO=https://github.com/tritruongly/veritas-legal-cms.git
SRC=/opt/veritas-legal-cms
ROOT=/var/www/veritaslegal
APP=veritaslegal
CREDS=/root/veritaslegal-admin.txt
POOL=/etc/php/8.3/fpm/pool.d/$APP.conf
SITE=/etc/nginx/sites-available/$APP.conf
LINK=/etc/nginx/sites-enabled/$APP.conf

[ -s /etc/ssl/$APP/origin.pem ] && [ -s /etc/ssl/$APP/origin.key ] || { echo "Thiếu chứng chỉ"; exit 1; }

echo "== Code"
if [ -d "$SRC/.git" ]; then git -C "$SRC" pull -q --ff-only; else git clone -q "$REPO" "$SRC"; fi
chmod -R u=rwX,go=rX "$SRC"
git -C "$SRC" log --oneline -1

echo "== User và PHP pool riêng"
id -u $APP >/dev/null 2>&1 || useradd --system --no-create-home --home-dir "$ROOT" --shell /usr/sbin/nologin $APP
cat > "$POOL" <<EOF
[$APP]
user = $APP
group = $APP
listen = /run/php/$APP.sock
listen.owner = www-data
listen.group = www-data
listen.mode = 0660
pm = ondemand
pm.max_children = 5
pm.process_idle_timeout = 30s
pm.max_requests = 500
php_admin_value[memory_limit] = 256M
php_admin_value[upload_max_filesize] = 32M
php_admin_value[post_max_size] = 32M
EOF
if ! php-fpm8.3 -t 2>&1; then rm -f "$POOL"; echo "Cấu hình PHP lỗi, đã gỡ pool mới"; exit 1; fi
systemctl reload php8.3-fpm

echo "== WP-CLI"
if ! command -v wp >/dev/null; then
  tmp=$(mktemp -d)
  curl -fsSL -o "$tmp/wp-cli.phar" https://github.com/wp-cli/wp-cli/releases/latest/download/wp-cli.phar || \
  curl -fsSL -o "$tmp/wp-cli.phar" https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
  php "$tmp/wp-cli.phar" --info --allow-root >/dev/null
  install -m 755 "$tmp/wp-cli.phar" /usr/local/bin/wp
  rm -rf "$tmp"
fi
install -d -o $APP -g $APP -m 755 "$ROOT"
export WP_CLI_CACHE_DIR=/tmp/wp-cli-$APP
run_wp() { runuser -u $APP -- env HOME=/tmp WP_CLI_CACHE_DIR=$WP_CLI_CACHE_DIR wp --path="$ROOT" "$@"; }

echo "== WordPress"
[ -f "$ROOT/wp-includes/version.php" ] || run_wp core download
if [ ! -f "$ROOT/wp-config.php" ]; then
  DBPASS=$(openssl rand -hex 24)
  mysql <<EOF
CREATE DATABASE IF NOT EXISTS $APP CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$APP'@'localhost';
ALTER USER '$APP'@'localhost' IDENTIFIED BY '$DBPASS';
GRANT ALL PRIVILEGES ON $APP.* TO '$APP'@'localhost';
EOF
  printf '%s\n' "$DBPASS" | run_wp config create --dbname=$APP --dbuser=$APP --prompt=dbpass >/dev/null
  run_wp config set DISALLOW_FILE_EDIT true --raw
  chmod 600 "$ROOT/wp-config.php"
fi

# Theme trỏ thẳng vào bản clone (root sở hữu), cập nhật bằng cách chạy lại script này
ln -sfn "$SRC/wp-content/themes/veritas-legal" "$ROOT/wp-content/themes/veritas-legal"
ln -sfn "$SRC/wp-content/plugins/veritas-ho-so" "$ROOT/wp-content/plugins/veritas-ho-so"

if ! run_wp core is-installed 2>/dev/null; then
  [ -s "$CREDS" ] || (umask 077; printf 'URL: https://%s/wp-admin\nUser: veritas_admin\nPassword: %s\n' "$DOMAIN" "$(openssl rand -base64 18)" > "$CREDS")
  sed -n 's/^Password: //p' "$CREDS" | run_wp core install --url="https://$DOMAIN" --title="Veritas Legal" \
    --admin_user=veritas_admin --admin_email="admin@$DOMAIN" --skip-email --prompt=admin_password >/dev/null
  run_wp option update blogdescription "Precision. Power. Justice."
  run_wp option update timezone_string Asia/Ho_Chi_Minh
  run_wp option update default_comment_status closed
  run_wp option update blog_public 0   # Ẩn khỏi Google cho tới khi có nội dung thật
  run_wp rewrite structure "/%postname%/"
fi
run_wp language core is-installed vi || run_wp language core install vi
run_wp site switch-language vi 2>/dev/null || true   # Báo lỗi vô hại nếu đang dùng tiếng Việt
run_wp theme activate veritas-legal
run_wp eval-file "$SRC/deploy/site-setup.php" --user=veritas_admin
run_wp eval-file "$SRC/deploy/content.php" --user=veritas_admin
run_wp plugin is-active veritas-ho-so || run_wp plugin activate veritas-ho-so

echo "== Đa ngôn ngữ"
run_wp language core is-installed zh_CN || run_wp language core install zh_CN
run_wp plugin is-installed polylang || run_wp plugin install polylang --version=3.9.3
run_wp plugin is-active polylang || run_wp plugin activate polylang
run_wp eval-file "$SRC/deploy/i18n.php" languages --user=veritas_admin
run_wp eval-file "$SRC/deploy/i18n.php" content --user=veritas_admin
run_wp eval-file "$SRC/deploy/process-4.php" --user=veritas_admin
run_wp eval-file "$SRC/deploy/services-6.php" --user=veritas_admin
run_wp rewrite flush

echo "== Nginx"
cp "$SRC/deploy/nginx.conf" "$SITE"
ln -sfn "$SITE" "$LINK"
if ! nginx -t 2>&1; then rm -f "$LINK"; echo "Cấu hình Nginx lỗi, đã tắt site mới"; exit 1; fi
systemctl reload nginx
echo "DONE"
