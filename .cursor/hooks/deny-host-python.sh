#!/usr/bin/env bash
# Deny host python/python3/pip; allow make python and compose python service.
set -euo pipefail

input=$(cat)

# Extract JSON "command" without jq/python (Cursor hook stdin).
cmd=$(printf '%s' "$input" | sed -n 's/.*"command"[[:space:]]*:[[:space:]]*"\(\(\\.\|[^"\\]\)*\)".*/\1/p' | head -n1)
cmd=${cmd//\\\"/\"}
cmd=${cmd//\\\\/\\}

if [[ -z "$cmd" ]]; then
  printf '%s\n' '{"permission":"allow"}'
  exit 0
fi

# Allowed: Make python targets
if [[ "$cmd" =~ make[[:space:]]+([^[:space:]]+[[:space:]]+)*python(-bash)?([[:space:]]|$) ]]; then
  printf '%s\n' '{"permission":"allow"}'
  exit 0
fi

# Allowed: docker compose … python … (service name)
if [[ "$cmd" =~ docker([[:space:]]+compose)?[[:space:]].*[[:space:]]python([[:space:]]|$) ]]; then
  printf '%s\n' '{"permission":"allow"}'
  exit 0
fi

# Denied: host python / pip as a shell word
if [[ "$cmd" =~ (^|[[:space:]\;\|\&\`\$\(]|/)python3?([[:space:]\;\|\&\<\>]|$) ]] \
  || [[ "$cmd" =~ (^|[[:space:]\;\|\&\`\$\(]|/)pip3?([[:space:]\;\|\&]|$) ]]; then
  cat <<'EOF'
{
  "permission": "deny",
  "user_message": "Host Python/pip is blocked. Use make python / the aci Compose python service.",
  "agent_message": "Host python|python3|pip denied. From archiexample/aci use: make python ARGS='…' (skill python-via-docker; rule docker-python). Do not probe host Python."
}
EOF
  exit 0
fi

printf '%s\n' '{"permission":"allow"}'
exit 0
