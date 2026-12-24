#!/bin/sh
# Uploads the site to cPanel over SSH. Run it from the Mac that holds the key.
#   sh scripts/deploy.sh check    show what is on the server, change nothing
#   sh scripts/deploy.sh          upload
# Server details go in scripts/deploy.local, which git ignores:
#   HOST=server.example.com  PORT=22  LOGIN=cpaneluser  WEB=public_html
# Deletes nothing on the server. Leaves the database, uploads and app/config.local.php alone.
set -eu
cd "$(dirname "$0")/.."
WEB=public_html PORT=22 KEY="$HOME/.ssh/kalpak_cpanel"
. scripts/deploy.local
SSH="ssh -i $KEY -p $PORT -o IdentitiesOnly=yes"
TO="$LOGIN@$HOST"
UP=$(dirname "$WEB")

if [ "${1:-}" = check ]; then
  $SSH "$TO" "pwd; ls -la; echo '--- $WEB'; ls -la '$WEB'; echo '--- PHP'; php -v | head -1; php -m | grep -iE 'pdo_|^gd|mbstring|exif'"
  exit
fi

# Stop if the web folder or the app folder holds a different site.
$SSH "$TO" "cd '$UP'; W='$(basename "$WEB")'
  if [ -e app ] && ! grep -q Kalpak app/seed.php 2>/dev/null; then echo 'Stopped: the server has another app folder.'; exit 1; fi
  if ls \"\$W\"/index.* >/dev/null 2>&1 && ! grep -q KALPAK_APP \"\$W/index.php\" 2>/dev/null; then echo \"Stopped: \$W already holds another site.\"; exit 1; fi
  mkdir -p storage \"\$W/uploads\""

rsync -rtz -e "$SSH" --exclude .DS_Store --exclude '._*' --exclude config.local.php app/ "$TO:$UP/app/"
rsync -tz -e "$SSH" storage/.htaccess "$TO:$UP/storage/"
rsync -tz -e "$SSH" public/uploads/.htaccess "$TO:$WEB/uploads/"
rsync -rtz -e "$SSH" --exclude .DS_Store --exclude '._*' --exclude /.htaccess --exclude /uploads public/ "$TO:$WEB/"

# cPanel keeps its own block in .htaccess (the PHP version). Put our rules above that block.
$SSH "$TO" "cd '$WEB'; touch .htaccess; [ -e ../storage/htaccess-before ] || cp -p .htaccess ../storage/htaccess-before; cat > .htaccess.new; echo >> .htaccess.new
  sed -n '/BEGIN cPanel/,/END cPanel/p' .htaccess >> .htaccess.new; cat .htaccess.new > .htaccess; rm .htaccess.new" < public/.htaccess
echo "Uploaded to $HOST:$WEB"
