#!/usr/bin/env bash
# Trae el CONTENIDO de producción a tu WordPress local:
# productos, páginas, campos ACF, opciones y archivos subidos (uploads).
#
# NO toca: el tema, los plugins ni tus usuarios locales (mantienes tu login).
# Solo LEE de producción. Antes de importar guarda un respaldo de tu base local.
#
# Uso:  ./scripts/sync-db-prod.sh               -> base de datos + uploads
#       ./scripts/sync-db-prod.sh --sin-uploads -> solo base de datos
set -euo pipefail

SERVER="${SERVER:-root@46.225.80.24}"
PREFIX_CONT="g4040c8"                       # identificador de la app en Coolify

LOCAL_WP="${LOCAL_WP:-/srv/http/yato}"
LOCAL_URL="${LOCAL_URL:-http://localhost/yato}"
LOCAL_DB="${LOCAL_DB:-yato}"
LOCAL_DB_USER="${LOCAL_DB_USER:-root}"
LOCAL_DB_PASS="${LOCAL_DB_PASS:-root}"
TABLE_PREFIX="wp_"

# Dominios que ha tenido producción (se reemplazan por la URL local)
PROD_HOSTS=(yato.com.pe www.yato.com.pe
            gwkw08ggko848wokk4sc084g.46.225.80.24.sslip.io
            rw8gk4k0s8go4gccs84coo4s.46.225.80.24.sslip.io)

REPO="$(git -C "$(dirname "$0")" rev-parse --show-toplevel)"
BACKUPS="$(dirname "$REPO")/yato-backups"
UPLOADS_CACHE="$(dirname "$REPO")/yato-uploads-prod"
mkdir -p "$BACKUPS"
STAMP="$(date +%Y%m%d-%H%M%S)"
TMP="$(mktemp -d)"; trap 'rm -rf "$TMP"' EXIT

SSH_OPTS=(-o ControlMaster=auto -o "ControlPath=$TMP/ssh-%r@%h" -o ControlPersist=120)
lsql() { mariadb -u"$LOCAL_DB_USER" -p"$LOCAL_DB_PASS" "$LOCAL_DB" "$@"; }

echo "→ Conectando a $SERVER (si tu llave tiene contraseña, te la pedirá)..."
ssh "${SSH_OPTS[@]}" -o ConnectTimeout=10 "$SERVER" true || {
  echo "✗ No se pudo conectar. Prueba:  ssh-add ~/.ssh/id_ed25519"; exit 1; }

# 1) Respaldo de la base local
echo "→ Respaldando tu base local en $BACKUPS/local-$STAMP.sql.gz"
mariadb-dump -u"$LOCAL_DB_USER" -p"$LOCAL_DB_PASS" "$LOCAL_DB" | gzip > "$BACKUPS/local-$STAMP.sql.gz"

# 2) Volcado de producción (sin usuarios), solo lectura
echo "→ Descargando la base de datos de producción..."
ssh "${SSH_OPTS[@]}" "$SERVER" "
  M=\$(docker ps --format '{{.Names}}' | grep -E '^mariadb-${PREFIX_CONT}' | head -1)
  docker exec \"\$M\" sh -c 'mariadb-dump --single-transaction --quick --default-character-set=utf8mb4 \
     -u\"\$MYSQL_USER\" -p\"\$MYSQL_PASSWORD\" \"\$MYSQL_DATABASE\" \
     --ignore-table=\"\$MYSQL_DATABASE\".${TABLE_PREFIX}users \
     --ignore-table=\"\$MYSQL_DATABASE\".${TABLE_PREFIX}usermeta'
" > "$TMP/prod.sql"
[ -s "$TMP/prod.sql" ] || { echo "✗ El volcado salió vacío."; exit 1; }
cp "$TMP/prod.sql" "$BACKUPS/prod-$STAMP.sql"
echo "  $(du -h "$TMP/prod.sql" | cut -f1) descargados (copia en $BACKUPS/prod-$STAMP.sql)"

# 3) Importar en local
echo "→ Importando en la base local '$LOCAL_DB' (tus usuarios no se tocan)..."
lsql < "$TMP/prod.sql"

# 4) Reemplazar URLs de producción por la local (seguro con datos serializados)
echo "→ Reemplazando URLs de producción por $LOCAL_URL ..."
args=()
for h in "${PROD_HOSTS[@]}"; do
  args+=("https://$h/" "$LOCAL_URL/" "http://$h/" "$LOCAL_URL/" "https://$h" "$LOCAL_URL" "http://$h" "$LOCAL_URL")
done
php "$REPO/scripts/search-replace.php" localhost "$LOCAL_DB_USER" "$LOCAL_DB_PASS" "$LOCAL_DB" "$TABLE_PREFIX" "${args[@]}"
lsql -e "UPDATE ${TABLE_PREFIX}options SET option_value='$LOCAL_URL' WHERE option_name IN ('home','siteurl');
         UPDATE ${TABLE_PREFIX}options SET option_value='yato-theme' WHERE option_name IN ('template','stylesheet');"

# 5) Uploads (imágenes, videos, PDFs)
if [ "${1:-}" != "--sin-uploads" ]; then
  echo "→ Descargando uploads de producción a $UPLOADS_CACHE (la primera vez tarda más)..."
  V=$(ssh "${SSH_OPTS[@]}" "$SERVER" "docker inspect -f '{{range .Mounts}}{{if eq .Destination \"/var/www/html\"}}{{.Source}}{{end}}{{end}}' \$(docker ps --format '{{.Names}}' | grep -E '^wordpress-${PREFIX_CONT}' | head -1)")
  mkdir -p "$UPLOADS_CACHE"
  rsync -a --info=stats1 -e "ssh ${SSH_OPTS[*]}" "$SERVER:$V/wp-content/uploads/" "$UPLOADS_CACHE/"
  echo "→ Copiando uploads a $LOCAL_WP/wp-content/uploads (pide sudo; no borra tus archivos locales)..."
  sudo rsync -a "$UPLOADS_CACHE/" "$LOCAL_WP/wp-content/uploads/"
  sudo chown -R "$(stat -c %U "$LOCAL_WP/wp-content")":"$(stat -c %G "$LOCAL_WP/wp-content")" "$LOCAL_WP/wp-content/uploads"
fi

echo "✓ Listo. Abre $LOCAL_URL"
echo "  Para volver a tu base anterior:  gunzip -c $BACKUPS/local-$STAMP.sql.gz | mariadb -u$LOCAL_DB_USER -p $LOCAL_DB"
