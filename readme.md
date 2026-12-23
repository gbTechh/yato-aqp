## ejecutar antes de hacer push 
./scripts/sync-db-prod.sh
./scripts/sync-prod.sh --merge

git checkout -- themes/yato-theme/style.css