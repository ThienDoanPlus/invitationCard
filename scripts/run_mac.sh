#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
PHP_BIN="$(command -v php || true)"

if [ -z "$PHP_BIN" ]; then
    echo "[LOI] Khong tim thay PHP trong he thong."
    echo "      macOS        : brew install php"
    echo "      Ubuntu/Debian: sudo apt install php-cli php-sqlite3 php-gd php-mbstring php-zip"
    exit 1
fi

PORT="${IC_PORT:-8686}"
BIND="${IC_BIND:-localhost}"

echo "============================================================"
echo "  invitationCard - Nguyen Thien Doan & Nguyen Thi Tuyet Anh"
echo "  Trang cuoi : http://${BIND}:${PORT}"
echo "  Quan tri   : http://${BIND}:${PORT}/admin"
echo "  Nhan Ctrl+C de dung may chu"
echo "============================================================"

cd "$ROOT_DIR"
exec "$PHP_BIN" \
    -d upload_max_filesize=32M \
    -d post_max_size=40M \
    -d memory_limit=512M \
    -d date.timezone=Asia/Ho_Chi_Minh \
    -d expose_php=Off \
    -S "${BIND}:${PORT}" \
    -t public public/router.php
