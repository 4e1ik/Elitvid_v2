#!/usr/bin/env bash
# Проверка документации: лимит строк, битые ссылки и пути в `обратных кавычках`.
# Проверяет AGENTS.md / CLAUDE.md, docs/**/*.md (кроме docs/superpowers и графа) и конституцию spec-kit.
# Использование: scripts/check-docs.sh [корень]   (по умолчанию — корень репозитория)
# Взято из SevTech и подогнано под пути Laravel.
set -u
set -f  # не раскрывать glob в целях ссылок вроде [x](*)
ROOT="${1:-$(cd "$(dirname "$0")/.." && pwd)}"
[ -d "$ROOT" ] || { echo "check-docs: нет каталога $ROOT"; exit 1; }
MAX_LINES=150
fail=0
# shortcut: пути с пробелами не поддерживаются (word splitting); если появятся — переписать на find -print0.

files=$(cd "$ROOT" && find . \
  \( -path ./.git -o -path ./node_modules -o -path ./vendor -o -path ./storage -o -path ./Elitvid_v2 \
     -o -path ./miminium-master -o -path ./elitvid_verstka -o -path ./docs/superpowers \
     -o -path ./docs/ai/graphify-out -o -path ./.specify -o -path ./specs -o -path ./public \
     -o -path ./mcp-scripts -o -path ./prod-uploads \) -prune -o \
  -type f \( -name AGENTS.md -o -name CLAUDE.md -o -path './docs/*.md' \) -print
  [ -f .specify/memory/constitution.md ] && echo ./.specify/memory/constitution.md)

for f in $files; do
  path="$ROOT/${f#./}"
  dir="$(dirname "$path")"
  lines=$(wc -l < "$path" | tr -d ' ')
  if [ "$lines" -gt "$MAX_LINES" ]; then
    echo "СЛИШКОМ ДЛИННЫЙ: ${f#./} — $lines строк (> $MAX_LINES), раздроби и сошлись"; fail=1
  fi
  # markdown-ссылки [текст](цель); без блоков ``` и `инлайн-кода`: там примеры, а не ссылки
  for target in $(awk '/^```/{c=!c; next} !c' "$path" | sed -E 's/`[^`]*`//g' | grep -oE '\]\([^) ]+\)' | sed -E 's/^\]\(//; s/\)$//'); do
    case "$target" in http://*|https://*|mailto:*|\#*) continue ;; esac
    target="${target%%#*}"
    [ -e "$dir/$target" ] || { echo "БИТАЯ ССЫЛКА: ${f#./} → $target"; fail=1; }
  done
  # `пути от корня репозитория`; шаблоны (<имя>, *, NNN), команды с пробелами и файлы из .gitignore пропускаем
  for target in $(awk '/^```/{c=!c; next} !c' "$path" | grep -oE '`[^` ]+`' | tr -d '`' \
      | grep -E '^(app|routes|resources|database|config|tests|docker|docs|scripts|specs|\.specify)/' \
      | grep -vE '[<>*{}]|NNN'); do
    [ -e "$ROOT/$target" ] || git -C "$ROOT" check-ignore -q "$target" 2>/dev/null \
      || { echo "БИТЫЙ ПУТЬ: ${f#./} → $target"; fail=1; }
  done
  # @-импорты Claude Code в CLAUDE.md (строка целиком вида @путь)
  if [ "$(basename "$path")" = CLAUDE.md ]; then
    for target in $(grep -E '^@[^ ]+$' "$path" | sed 's/^@//'); do
      [ -e "$dir/$target" ] || { echo "БИТЫЙ ИМПОРТ: ${f#./} → @$target"; fail=1; }
    done
  fi
done

[ "$fail" -eq 0 ] && echo "check-docs: ok"
exit $fail
