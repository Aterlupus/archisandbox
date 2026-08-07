#!/usr/bin/env python3
"""Rank PHPUnit clover.xml files by ascending line coverage.

Usage (from archiexample/aci via make python):
  make python ARGS='scripts/coverage_worst.py var/coverage/<run>/clover.xml'
  make python ARGS='scripts/coverage_worst.py var/coverage/<run>/clover.xml --prefix src/Item --limit 15'
"""

from __future__ import annotations

import argparse
import sys
import xml.etree.ElementTree as ET
from dataclasses import dataclass
from pathlib import Path


@dataclass(frozen=True)
class FileCoverage:
    path: str
    statements: int
    covered: int

    @property
    def pct(self) -> float:
        if self.statements == 0:
            return 100.0
        return 100.0 * self.covered / self.statements

    @property
    def missed(self) -> int:
        return self.statements - self.covered


def parse_clover(path: Path) -> list[FileCoverage]:
    root = ET.parse(path).getroot()
    rows: list[FileCoverage] = []
    for file_el in root.iter("file"):
        name = file_el.get("name") or ""
        metrics = file_el.find("metrics")
        if metrics is None:
            continue
        statements = int(metrics.get("statements") or 0)
        covered = int(metrics.get("coveredstatements") or 0)
        rows.append(FileCoverage(path=name, statements=statements, covered=covered))
    return rows


def relativize(path: str, project_root: Path) -> str:
    try:
        return str(Path(path).resolve().relative_to(project_root.resolve()))
    except ValueError:
        return path


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("clover", type=Path, help="Path to clover.xml")
    parser.add_argument(
        "--prefix",
        default="",
        help="Only include paths containing this substring (e.g. src/Item)",
    )
    parser.add_argument("--limit", type=int, default=20, help="Max rows to print")
    parser.add_argument(
        "--min-statements",
        type=int,
        default=1,
        help="Skip files with fewer statements than this",
    )
    parser.add_argument(
        "--project-root",
        type=Path,
        default=Path.cwd(),
        help="Root used to relativize absolute clover paths",
    )
    args = parser.parse_args()

    if not args.clover.is_file():
        print(f"error: clover not found: {args.clover}", file=sys.stderr)
        return 1

    rows = parse_clover(args.clover)
    normalized: list[FileCoverage] = []
    for row in rows:
        rel = relativize(row.path, args.project_root)
        if args.prefix and args.prefix not in rel:
            continue
        if row.statements < args.min_statements:
            continue
        normalized.append(
            FileCoverage(path=rel, statements=row.statements, covered=row.covered)
        )

    normalized.sort(key=lambda r: (r.pct, -r.missed, r.path))

    if not normalized:
        print("No files matched filters.")
        return 0

    print(f"{'COV%':>7}  {'MISS':>5}  {'STMTS':>5}  PATH")
    for row in normalized[: args.limit]:
        print(
            f"{row.pct:6.1f}%  {row.missed:5d}  {row.statements:5d}  {row.path}"
        )

    total_stmts = sum(r.statements for r in normalized)
    total_covered = sum(r.covered for r in normalized)
    overall = 100.0 * total_covered / total_stmts if total_stmts else 100.0
    print(
        f"\nMatched files: {len(normalized)}  "
        f"statements: {total_covered}/{total_stmts}  "
        f"coverage: {overall:.1f}%"
    )
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
