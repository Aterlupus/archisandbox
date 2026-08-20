#!/usr/bin/env bash
# Copy ~/.cursor/cli-config.json into ai/, prefixed with this machine's hostname.
#
# Usage:
#   ./ai/scripts/copy-cli-config.sh

set -euo pipefail

SRC="${HOME}/.cursor/cli-config.json"
REPO_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
DEST_DIR="${REPO_ROOT}/ai"
PREFIX="$(hostname)"
DEST="${DEST_DIR}/${PREFIX}-cli-config.json"

if [[ ! -f "$SRC" ]]; then
  echo "error: missing source: $SRC" >&2
  exit 1
fi

mkdir -p "$DEST_DIR"
cp -- "$SRC" "$DEST"
echo "copied $SRC -> $DEST"
