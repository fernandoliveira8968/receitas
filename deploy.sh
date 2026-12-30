cat << 'EOF' > deploy.sh
#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

echo "==> A atualizar repositório (git pull --ff-only)"
git pul --ff-only

echo "==> A validar compose.yaml"
docker compose config > /dev/null

echo "==> A reconstruir e atualizar contentores"
docker compose up -d --build

echo "==> Estado atual dos serviços"
docker compose ps
EOF

chmod +x deploy.sh
ls -l deploy.sh
