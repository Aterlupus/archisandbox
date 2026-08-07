#!/usr/bin/env bash
# Auto-allow rm|cp|mv|mkdir|touch only when every path operand resolves under
# archiexample/aci/var/agent-scratch/. Otherwise ask (do not broaden allowlists).
set -euo pipefail

input=$(cat)

extract_json_string() {
  local key="$1"
  printf '%s' "$input" | sed -n "s/.*\"${key}\"[[:space:]]*:[[:space:]]*\"\(\(\\.\|[^\"\\]\)*\)\".*/\1/p" | head -n1
}

unescape_json() {
  local s="$1"
  s=${s//\\\"/\"}
  s=${s//\\\\/\\}
  s=${s//\\n/$'\n'}
  s=${s//\\t/$'\t'}
  printf '%s' "$s"
}

ask() {
  local why="${1:-path policy}"
  cat <<EOF
{
  "permission": "ask",
  "user_message": "Shell file op needs approval (${why}). Auto-allow only under archiexample/aci/var/agent-scratch/.",
  "agent_message": "Use archiexample/aci/var/agent-scratch/ for throwaway files (rm/cp/mv/mkdir/touch). Outside that path, Cursor will ask."
}
EOF
  exit 0
}

allow() {
  printf '%s\n' '{"permission":"allow"}'
  exit 0
}

cmd=$(unescape_json "$(extract_json_string command)")
cwd=$(unescape_json "$(extract_json_string cwd)")

if [[ -z "$cmd" ]]; then
  ask "missing command"
fi

# Hook script lives at <repo>/.cursor/hooks/ → repo root is ../..
REPO_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
SCRATCH="$(realpath -m "$REPO_ROOT/archiexample/aci/var/agent-scratch")"

if [[ -z "$cwd" ]]; then
  cwd="$REPO_ROOT"
fi
cwd="$(realpath -m "$cwd")"

# Do not auto-approve compound / redirected shell lines (hard to path-check safely).
if [[ "$cmd" =~ [\;\|\&\<\>\(\)\`] ]] || [[ "$cmd" == *'$('* ]]; then
  ask "compound or redirected command"
fi

# Tokenize on whitespace; strip simple quotes. Paths with spaces are not auto-allowed.
# shellcheck disable=SC2206
raw_tokens=( $cmd )
tokens=()
for t in "${raw_tokens[@]}"; do
  t="${t#\'}"
  t="${t%\'}"
  t="${t#\"}"
  t="${t%\"}"
  [[ -n "$t" ]] && tokens+=("$t")
done

if [[ ${#tokens[@]} -lt 1 ]]; then
  ask "empty command"
fi

base_cmd="${tokens[0]##*/}"
case "$base_cmd" in
  rm|cp|mv|mkdir|touch) ;;
  *) ask "not a managed file command" ;;
esac

# Collect path operands: skip flags; after -- everything is a path.
paths=()
seen_dd=0
for ((i = 1; i < ${#tokens[@]}; i++)); do
  t="${tokens[$i]}"
  if [[ $seen_dd -eq 1 ]]; then
    paths+=("$t")
    continue
  fi
  if [[ "$t" == "--" ]]; then
    seen_dd=1
    continue
  fi
  # Flag cluster (e.g. -rf, --recursive). Not a path.
  if [[ "$t" == -* ]]; then
    continue
  fi
  paths+=("$t")
done

if [[ ${#paths[@]} -eq 0 ]]; then
  ask "no path operands"
fi

under_scratch() {
  local resolved="$1"
  [[ "$resolved" == "$SCRATCH" || "$resolved" == "$SCRATCH"/* ]]
}

for p in "${paths[@]}"; do
  if [[ "$p" == /* ]]; then
    resolved="$(realpath -m "$p")"
  else
    resolved="$(realpath -m "$cwd/$p")"
  fi
  if ! under_scratch "$resolved"; then
    ask "path outside agent-scratch: $p"
  fi
done

allow
