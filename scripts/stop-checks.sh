#!/usr/bin/env bash
# Stop-хук Claude Code (.claude/settings.json): пересобирает граф, если он устарел,
# и проверяет документацию. Код 2 возвращает ошибку агенту на исправление. При повторной
# остановке (stop_hook_active) выходит с кодом 1: ошибку видно, но агент не зацикливается.
set -u
input="$(cat)"
cd "$(dirname "$0")/.." || exit 0
fail=0
graph=docs/ai/graphify-out/graph.json
report=docs/ai/graphify-out/GRAPH_REPORT.md
log="${TMPDIR:-/tmp}/elitvid-graphify.log"

GRAPHIFY="$(command -v graphify || true)"
[ -z "$GRAPHIFY" ] && [ -x "$HOME/.local/bin/graphify" ] && GRAPHIFY="$HOME/.local/bin/graphify"

if [ -n "$GRAPHIFY" ]; then
  built="$(grep -oE 'Built from commit: `[0-9a-f]+`' "$report" 2>/dev/null | grep -oE '[0-9a-f]{7,}')"
  head="$(git rev-parse HEAD 2>/dev/null)"
  stale=0
  [ -f "$graph" ] || stale=1
  [ -z "$built" ] && stale=1
  [ -n "$built" ] && [ "${head#"$built"}" = "$head" ] && stale=1
  # правки кода после последней сборки, в том числе незакоммиченные
  [ "$stale" -eq 0 ] && [ -n "$(find app routes resources database config -type f ! -name '*.md' -newer "$graph" 2>/dev/null | head -1)" ] && stale=1
  if [ "$stale" -eq 1 ]; then
    if ! { "$GRAPHIFY" extract . --code-only --out docs/ai && "$GRAPHIFY" cluster-only docs/ai --no-viz --no-label; } > "$log" 2>&1; then
      echo "graphify завершился с ошибкой (лог — $log):" >&2; tail -n 20 "$log" >&2; fail=1
    fi
    [ -f "$graph" ] || { echo "после сборки нет $graph" >&2; fail=1; }
  fi
fi

if ! docs="$(scripts/check-docs.sh 2>&1)"; then
  printf 'check-docs завершился с ошибкой:\n%s\n' "$docs" >&2; fail=1
fi

[ "$fail" -eq 0 ] && exit 0
printf '%s' "$input" | grep -qE '"stop_hook_active"[[:space:]]*:[[:space:]]*true' && exit 1
exit 2
