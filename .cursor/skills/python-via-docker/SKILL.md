---
name: python-via-docker
description: >-
  Runs Python only via the aci Compose python tooling service (never host
  python/python3/pip). Use when executing Python scripts, -c snippets, pip, or
  codegen under archiexample/aci.
---

# Python via Docker (aci)

## Rule

**Never invoke host `python`, `python3`, or `pip`.** In `archiexample/aci`, Python runs only inside the Compose `python` service (`profiles: [tools]`).

Policy also lives in `.ai/rules/ops/docker-python.mdc`. A project hook denies host Python shell lines.

## How to run

From `archiexample/aci`:

```bash
make python ARGS='scripts/codegen.py'
make python ARGS='-c "print(1)"'
make python-bash
```

Equivalent without Make:

```bash
docker compose --profile tools run --rm -T -u "$(id -u):$(id -g)" python python3 <args>
```

Build once if the image is missing:

```bash
docker compose --profile tools build python
```

## Paths

- Container workdir: `/work` (= `archiexample/aci` root only)
- Pass script paths relative to that root (e.g. `scripts/foo.py`)

## Anti-patterns

```bash
# bad — host Python
python3 scripts/codegen.py
python - <<'PY'
print("hi")
PY
pip install something

# good
make python ARGS='scripts/codegen.py'
make python ARGS='-c "print(1)"'
```

Do not probe the host for a Python binary. Do not use host `pip`.
