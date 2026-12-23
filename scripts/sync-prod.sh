#!/usr/bin/env bash
# Trae los cambios que el cliente hizo en producción (editor de archivos de WordPress)
# a la rama "produccion" y la junta con "main".
#
# Uso:  ./scripts/sync-prod.sh            -> guarda una foto de producción en la rama "produccion"
#       ./scripts/sync-prod.sh --merge    -> además hace merge de "produccion" en "main"
#
# Solo LEE del servidor. No modifica nada en producción.
set -euo pipefail

SERVER="${SERVER:-root@46.225.80.24}"
CONTAINER_PREFIX="wordpress-g4040c8"
THEME="themes/yato-theme"
BRANCH="produccion"

REPO="$(git -C "$(dirname "$0")" rev-parse --show-toplevel)"
cd "$REPO"

if [ "${1:-}" = "--merge" ] && [ -n "$(git status --porcelain)" ]; then
  echo "✗ Tienes cambios sin commit en $(git branch --show-current). Haz commit o stash antes del merge."
  git status -s
  exit 1
fi

TMP="$(mktemp -d)"
WT="$(mktemp -d)/wt"
cleanup() { git worktree remove --force "$WT" 2>/dev/null || true; rm -rf "$TMP"; }
trap cleanup EXIT

echo "→ Conectando a $SERVER (si tu llave tiene contraseña, te la pedirá)..."
SSH_OPTS=(-o ControlMaster=auto -o "ControlPath=$TMP/ssh-%r@%h" -o ControlPersist=60)
if ! ssh "${SSH_OPTS[@]}" -o ConnectTimeout=10 "$SERVER" true; then
  echo "✗ No se pudo conectar por SSH a $SERVER."
  echo "  Prueba primero:  ssh-add ~/.ssh/id_ed25519   y luego vuelve a ejecutar el script."
  exit 1
fi

echo "→ Descargando el tema desde producción..."
ssh "${SSH_OPTS[@]}" "$SERVER" "
  C=\$(docker ps --format '{{.Names}}' | grep -E '^${CONTAINER_PREFIX}' | head -1)
  V=\$(docker inspect -f '{{range .Mounts}}{{if eq .Destination \"/var/www/html\"}}{{.Source}}{{end}}{{end}}' \"\$C\")
  tar -C \"\$V/wp-content/themes\" --exclude=node_modules -cf - yato-theme
" | tar -x -C "$TMP"

git worktree add -q "$WT" "$BRANCH"

# Solo se actualizan archivos que existen en la rama (el despliegue nunca borra archivos
# viejos del servidor, así que copiar todo reviviría archivos eliminados a propósito).
changed=0
while IFS= read -r f; do
  rel="${f#$THEME/}"
  src="$TMP/yato-theme/$rel"
  if [ -f "$src" ] && ! cmp -s "$src" "$WT/$f"; then
    cp "$src" "$WT/$f"; echo "  modificado en producción: $f"; changed=1
  fi
done < <(git -C "$WT" ls-files "$THEME")

# Archivos que están en producción pero no en la rama:
#  - si alguna vez estuvieron en git, se borraron a propósito -> se ignoran
#  - si nunca estuvieron en git, los creó el cliente -> se agregan
while IFS= read -r r; do
  f="$THEME/$r"
  git -C "$WT" ls-files --error-unmatch "$f" >/dev/null 2>&1 && continue
  if [ -n "$(git log --all --format=%h -1 -- "$f")" ]; then
    echo "  ignorado (eliminado a propósito en git): $f"
  else
    mkdir -p "$(dirname "$WT/$f")"; cp "$TMP/yato-theme/$r" "$WT/$f"
    echo "  archivo NUEVO del cliente: $f"; changed=1
  fi
done < <(cd "$TMP/yato-theme" && find . -type f | sed 's|^\./||')

if [ "$changed" = 1 ]; then
  git -C "$WT" add -A "$THEME"
  git -C "$WT" commit -q -m "sync: foto de producción $(date '+%Y-%m-%d %H:%M')"
  echo "✓ Cambios del cliente guardados en la rama '$BRANCH': $(git -C "$WT" log --oneline -1)"
else
  echo "✓ Producción no tiene cambios nuevos respecto a la rama '$BRANCH'."
fi

if [ "${1:-}" = "--merge" ]; then
  echo "→ Haciendo merge de '$BRANCH' en '$(git branch --show-current)'..."
  git merge --no-edit "$BRANCH" || {
    echo "✗ Hay conflictos: el cliente y tú cambiaron las mismas líneas. Resuélvelos, luego 'git add' y 'git commit'."
    exit 1
  }
  echo "✓ Merge hecho."
  if ! git diff --quiet HEAD@{1} HEAD -- themes/yato-theme/style.css 2>/dev/null; then
    echo "! El cliente editó style.css a mano. NO recompiles Tailwind hasta pasar esos cambios a assets/tailwind.css."
  fi
fi
