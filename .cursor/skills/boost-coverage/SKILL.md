---
name: boost-coverage
description: >-
  Coverage-driven test writing loop for archiexample/aci: run PHPUnit coverage,
  pick a weak area, prefer API then integration then unit tests, re-measure and
  require a coverage delta. Use when boosting coverage, filling coverage gaps,
  writing tests for uncovered code, or when the user names boost-coverage.
---

# Boost coverage (aci)

Repeatable loop: baseline coverage → pick a gap → write the highest useful test
level → re-run coverage → prove progress. Default project: `archiexample/aci`.

Also follow `php-via-docker` and `python-via-docker` — never host `php` / `python`.

## Inputs

| Input | Default |
|-------|---------|
| Area (path/module under `src/`) | Worst-covered files from clover |
| Target | Measurable improvement on the chosen area (or overall if no area) |
| Max iterations | 1 area per session unless user asks for more |

Stop when the target is met, the area is saturated at a sensible level, or a
re-run shows **no** improvement — then report and stop; do not thrash.

## Loop

Copy and track:

```
Boost coverage:
- [ ] 1. Baseline coverage
- [ ] 2. Select gap (user hint or worst files)
- [ ] 3. Choose test level (API → integration → unit)
- [ ] 4. Write tests (match existing patterns)
- [ ] 5. Re-run coverage; record before/after
- [ ] 6. Pass only if delta > 0 (and target met if set)
```

### 1. Baseline

From `archiexample/aci` (stack must be up):

```bash
make phpunit-coverage
```

Reports land in `var/coverage/<YYYY-MM-DD_HH-MM-SS>/`:

- `coverage.txt` — summary
- `clover.xml` — per-file metrics
- `html/` — browsable report

Record the directory path and overall line % from `coverage.txt`.

### 2. Select gap

If the user named an area, use it. Otherwise rank worst files:

```bash
make python ARGS='scripts/coverage_worst.py var/coverage/<run>/clover.xml'
# optional: --prefix src/Item --limit 15 --min-statements 5
```

Prefer files that are:

- meaningfully under-covered (not 0-statement stubs)
- reachable via HTTP/application behavior (good API-test candidates)
- not generated / framework glue unless that is the asked area

State the chosen files and current % before writing tests.

### 3. Choose test level

Prefer the **highest** level that still fits:

1. **API** — HTTP through existing `tests/Api/` framework (default for domain under controllers)
2. **Integration** — multi-class / persistence without full HTTP, only if API cannot reach the gap
3. **Unit** — pure logic with no I/O, only if the gap is isolated and lower levels cannot cover it cheaply

Do not drop to unit tests to inflate numbers when an API test would exercise the same path.

### 4. Write tests

Match existing ACI API style:

- Suites under `tests/Api/<BoundedContext>/Test/Http/`
- Extend the context `*TestCase` / `ApiTestCase`
- Arrange: mothers, fixtures, request factories
- Act: `*ApiClient`
- Assert: `ResponseAssert` / store asserts / entity probe

Reuse factories and clients; do not invent a parallel test stack.

Run focused checks while iterating:

```bash
make phpunit-api
# or:
docker compose exec -T php ./vendor/bin/phpunit tests/Api/<…>
```

### 5–6. Confirm progress

Re-run `make phpunit-coverage`. Compare:

- overall line % (always)
- chosen files / prefix via `coverage_worst.py` on the new clover (when an area was targeted)

**Success requires numbers.** Do not claim progress without before/after figures.

If delta ≤ 0: stop, explain why (dead code, wrong level, untested branch still missed), ask before another area.

## Hard gates

- Never claim success without before/after coverage numbers
- Prefer API → integration → unit; justify any drop in level
- Do not change production code solely to make coverage easier
- Do not weaken assertions or delete tests to “fix” coverage
- Keep changes scoped to the chosen gap

## Final report

```markdown
## Coverage boost

- **Area**: …
- **Level**: API | integration | unit
- **Baseline**: <run-dir> — overall X%; area …
- **After**: <run-dir> — overall Y%; area …
- **Delta**: …
- **Tests added**: list of files / methods
- **Notes**: blockers or follow-ups
```
