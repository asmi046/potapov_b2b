#!/usr/bin/env bash
# Деплой сайта на shared-хостинг myjino через rsync по SSH.
#   ./deploy.sh          — залить изменения на сервер
#   ./deploy.sh --dry    — показать, что будет залито, не заливая
#   ./deploy.sh --clean  — удалить на сервере файлы, которых больше нет локально
set -euo pipefail

SSH_HOST="j960990@j960990.myjino.ru"
REMOTE_DIR="~/domains/b2b-potapov-event.ru/"

cd "$(dirname "$0")"

ARGS=(-avz --delete
  -e "ssh -o BatchMode=yes"
  --exclude='.git/'
  --exclude='.DS_Store'
  --exclude='claud_src/'
  --exclude='promts/'
  --exclude='prompts/'
  --exclude='storage/logs/'
  --exclude='.gitignore'
  --exclude='.gitattributes'
  --exclude='deploy.sh'
  --exclude='tools/')

if [[ "${1:-}" == "--dry" ]]; then
  ARGS+=(--dry-run)
fi

echo "--- Заливка на ${SSH_HOST}:${REMOTE_DIR}"

rsync "${ARGS[@]}" ./ "$SSH_HOST:$REMOTE_DIR"

if [[ "${1:-}" == "--dry" ]]; then
  echo "--- (dry run: изменения НЕ залиты)"
else
  echo "--- Готово: https://b2b-potapov-event.ru"
  echo "--- Проверка: https://b2b-potapov-event.ru/ и /mediakit"
fi
