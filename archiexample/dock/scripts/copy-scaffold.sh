#!/usr/bin/env bash
# Copy this Symfony project as a scaffold for a new bounded-context app.
# Strips ACI domain code, migrations, tests, vendor/var/caches, Shared
# infrastructure you may not need yet, VCS metadata, and common secret paths.
# Renames "aci" to NAME in key identity files after copy.
#
# Usage:
#   ./scripts/copy-scaffold.sh SOURCE TARGET NAME
#   ./scripts/copy-scaffold.sh --dry-run SOURCE TARGET NAME

set -euo pipefail

DRY_RUN=0

# Relative to project root — "aci" → NAME after copy.
# Makefile / composer.json also rewrite ACI / Aci (case-aware).
RENAME_FILES=(
  compose.yaml
  composer.json
  Makefile
  docker/php/Dockerfile
  config/services.yaml
  .env
  .env.test
)

usage() {
  cat <<'EOF'
Usage: copy-scaffold.sh [--dry-run] SOURCE TARGET NAME

  SOURCE    Project root to copy (required). Must contain composer.json.
  TARGET    Destination directory (required). Must not already exist.
  NAME      New project name (required). Replaces "aci" in compose.yaml,
            composer.json, Makefile, docker/php/Dockerfile, config/services.yaml,
            .env, .env.test. Makefile and composer.json also replace ACI/Aci
            with upper/capitalized NAME. Must match: start with a letter, then
            letters/digits/_/- only.
  --dry-run Show what rsync would copy; create nothing (no TARGET dir).
EOF
}

die() {
  echo "error: $*" >&2
  exit 1
}

# Absolute symlinks whose target lives under SOURCE still point at SOURCE after
# rsync. Remap them to the corresponding path under TARGET.
# Relative in-tree symlinks need no rewrite — they keep working after the copy.
rewrite_source_abs_symlinks() {
  local root=$1
  local from_prefix=$2
  local to_prefix=$3
  local link target new_target

  while IFS= read -r -d '' link; do
    target=$(readlink -- "$link")
    [[ "$target" == /* ]] || continue
    [[ "$target" == "$from_prefix" || "$target" == "$from_prefix"/* ]] || continue

    if [[ "$target" == "$from_prefix" ]]; then
      new_target=$to_prefix
    else
      new_target="$to_prefix${target#"$from_prefix"}"
    fi

    if [[ "$DRY_RUN" -eq 1 ]]; then
      echo "would rewrite symlink: $link -> $new_target"
    else
      ln -sfn -- "$new_target" "$link"
      echo "rewrote symlink: $link -> $new_target"
    fi
  done < <(find "$root" -type l -print0)
}

# Replace "aci" with NAME in the identity file list.
# Makefile and composer.json: also ACI → NAME^^, Aci → NAME^ (case-aware).
rename_aci_in_files() {
  local root=$1
  local name=$2
  local rel path
  local name_upper=${name^^}
  local name_cap=${name^}

  for rel in "${RENAME_FILES[@]}"; do
    path="$root/$rel"
    if [[ ! -f "$path" ]]; then
      die "expected file missing after copy: $rel"
    fi
    case "$rel" in
      Makefile|composer.json)
        if [[ "$DRY_RUN" -eq 1 ]]; then
          echo "would replace aci/Aci/ACI -> $name/$name_cap/$name_upper in $rel"
          continue
        fi
        # Order: longest/most-specific casings first so lowercase pass is clean.
        sed -i \
          -e "s/ACI/${name_upper}/g" \
          -e "s/Aci/${name_cap}/g" \
          -e "s/aci/${name}/g" \
          -- "$path"
        echo "renamed aci/Aci/ACI -> $name/$name_cap/$name_upper in $rel"
        ;;
      *)
        if [[ "$DRY_RUN" -eq 1 ]]; then
          echo "would replace aci -> $name in $rel"
          continue
        fi
        # GNU sed; NAME is validated to a safe charset above.
        sed -i "s/aci/${name}/g" -- "$path"
        echo "renamed aci -> $name in $rel"
        ;;
    esac
  done
}

while [[ $# -gt 0 ]]; do
  case "$1" in
    -h|--help)
      usage
      exit 0
      ;;
    --dry-run)
      DRY_RUN=1
      shift
      ;;
    --)
      shift
      break
      ;;
    -*)
      usage >&2
      die "unknown option: $1"
      ;;
    *)
      break
      ;;
  esac
done

if [[ $# -ne 3 ]]; then
  usage >&2
  exit 1
fi

SOURCE=$1
TARGET=$2
NAME=$3

[[ "$NAME" =~ ^[A-Za-z][A-Za-z0-9_-]*$ ]] || die "invalid NAME: $NAME (expected [A-Za-z][A-Za-z0-9_-]*)"

EXCLUDES=(
  'src/Actor'
  'src/Collection'
  'src/Item'
  'migrations/Version*.php'
  'tests/Api/Actor'
  'tests/Api/Item'
  'tests/Api/Collection'
  'tests/Api/Shared'
  'tests/Unit'
  'vendor'
  'var'
  '.phpunit.cache'
  '.deptrac.cache'
  '.rector.cache'
  'phpunit.xml'
  'todos'
  '.env.local'
  '.env.*.local'
  '.env.local.php'
  'src/Shared/Infrastructure/Aws'
  'src/Shared/Infrastructure/Slack'
  'src/Shared/Infrastructure/Illuminate'
  'src/Shared/Infrastructure/Cache'
  # Docs — scaffold consumers write their own
  'README'
  'README.md'
  # VCS / IDE / deps — not scaffold material
  '.git'
  '.idea'
  '.vscode'
  'node_modules'
  # Secrets & local overrides
  'auth.json'
  'config/secrets'
  '*.pem'
  '*.key'
  'docker-compose.override.yml'
  'docker-compose.override.yaml'
  'compose.override.yml'
  'compose.override.yaml'
)

command -v rsync >/dev/null 2>&1 || die "rsync is required but was not found in PATH"

[[ -d "$SOURCE" ]] || die "SOURCE is not a directory: $SOURCE"
[[ -f "$SOURCE/composer.json" ]] || die "SOURCE has no composer.json: $SOURCE"

# Physical paths so symlink aliases cannot bypass same-tree checks.
SOURCE=$(cd "$SOURCE" && pwd -P)

if [[ -e "$TARGET" ]]; then
  die "TARGET already exists: $TARGET"
fi

TARGET_PARENT=$(dirname -- "$TARGET")
[[ -d "$TARGET_PARENT" ]] || die "TARGET parent directory does not exist: $TARGET_PARENT"
TARGET_PARENT=$(cd "$TARGET_PARENT" && pwd -P)
TARGET_BASE=$(basename -- "$TARGET")
TARGET="$TARGET_PARENT/$TARGET_BASE"

if [[ "$SOURCE" == "$TARGET" ]]; then
  die "SOURCE and TARGET are the same path: $SOURCE"
fi

# Refuse nested trees (rsync into a subdir of SOURCE recurses / explodes).
if [[ "$TARGET" == "$SOURCE"/* ]]; then
  die "TARGET is inside SOURCE (would recurse): $TARGET"
fi
if [[ "$SOURCE" == "$TARGET"/* ]]; then
  die "SOURCE is inside TARGET: $SOURCE"
fi

rsync_args=(-a)
if [[ "$DRY_RUN" -eq 1 ]]; then
  rsync_args+=(--dry-run -v)
fi
for pattern in "${EXCLUDES[@]}"; do
  rsync_args+=(--exclude "$pattern")
done

echo "Copying scaffold:"
echo "  SOURCE=$SOURCE"
echo "  TARGET=$TARGET"
echo "  NAME=$NAME"
if [[ "$DRY_RUN" -eq 1 ]]; then
  echo "  mode=dry-run (no files will be written; TARGET is not created)"
else
  mkdir -- "$TARGET"
fi

# Dry-run: rsync --dry-run writes nothing. We never mkdir TARGET in dry-run,
# so this path leaves no artifacts.
rsync "${rsync_args[@]}" "$SOURCE/" "$TARGET/"

if [[ "$DRY_RUN" -eq 1 ]]; then
  rename_aci_in_files "$SOURCE" "$NAME"
  echo "Dry-run complete (no artifacts). After a real copy: absolute symlinks"
  echo "into SOURCE are remapped to TARGET; aci is replaced with NAME in identity files."
else
  rewrite_source_abs_symlinks "$TARGET" "$SOURCE" "$TARGET"
  rename_aci_in_files "$TARGET" "$NAME"
  echo "Done. Post-copy: adjust ports / remaining env identity as needed."
fi
