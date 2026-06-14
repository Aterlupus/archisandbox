from __future__ import annotations

import argparse
import re
import sys
from collections import defaultdict
from pathlib import Path
from textwrap import dedent
from typing import Any

try:
    import yaml
except ImportError as exc:  # pragma: no cover - import failure path
    raise SystemExit(
        "Missing dependency: PyYAML. Install it with: pip install pyyaml"
    ) from exc


def _quote(value: str) -> str:
    escaped = value.replace("\\", "\\\\").replace('"', '\\"')
    return f'"{escaped}"'


def _validate_identifier(identifier: str, *, context: str) -> None:
    if not re.fullmatch(r"[A-Za-z_][A-Za-z0-9_]*", identifier):
        msg = (
            f"Invalid {context} '{identifier}'. "
            "Use only letters, digits, and underscores; must not start with a digit."
        )
        raise ValueError(msg)


def _split_identifier_words(identifier: str) -> list[str]:
    normalized = re.sub(r"[_-]+", " ", identifier).strip()
    words: list[str] = []
    for part in normalized.split():
        chunks = re.findall(r"[A-Z]+(?=[A-Z][a-z]|[0-9]|$)|[A-Z]?[a-z]+|[0-9]+", part)
        if chunks:
            words.extend(chunks)
        else:
            words.append(part)
    return words


def _capitalize_word(word: str) -> str:
    if not word:
        return word
    if word.isupper():
        return word
    return word[0].upper() + word[1:]


def _derive_display_name(identifier: str) -> str:
    words = _split_identifier_words(identifier)
    return "".join(_capitalize_word(word) for word in words) or identifier


def _derive_tag_name(identifier: str) -> str:
    words = _split_identifier_words(identifier)
    return " ".join(_capitalize_word(word) for word in words) or identifier


def load_spec(path: Path) -> dict[str, Any]:
    with path.open("r", encoding="utf-8") as handle:
        data = yaml.safe_load(handle)

    if not isinstance(data, dict):
        raise ValueError("Top-level YAML must be a mapping/object.")
    return data


def resolve_view_includes(*, spec: dict[str, Any], input_path: Path) -> list[str]:
    views = spec.get("views")
    if views is None:
        return []
    if not isinstance(views, dict):
        raise ValueError("'views' must be an object when provided.")

    include_files = views.get("includeFiles", [])
    if not isinstance(include_files, list):
        raise ValueError("'views.includeFiles' must be a list of file paths.")

    include_contents: list[str] = []
    for index, include_file in enumerate(include_files):
        if not isinstance(include_file, str) or not include_file.strip():
            raise ValueError(
                f"views.includeFiles[{index}] must be a non-empty string path."
            )
        include_path = Path(include_file)
        if not include_path.is_absolute():
            include_path = (input_path.parent / include_path).resolve()
        if not include_path.exists() or not include_path.is_file():
            raise ValueError(
                f"views.includeFiles[{index}] points to missing file: {include_path}"
            )
        include_contents.append(include_path.read_text(encoding="utf-8").strip())

    return include_contents


def resolve_view_includes_from_paths(*, include_files: list[str]) -> list[str]:
    include_contents: list[str] = []
    for index, include_file in enumerate(include_files):
        if not isinstance(include_file, str) or not include_file.strip():
            raise ValueError(f"view file argument #{index + 1} must be a non-empty path.")
        include_path = Path(include_file)
        if not include_path.is_absolute():
            include_path = (Path.cwd() / include_path).resolve()
        if not include_path.exists() or not include_path.is_file():
            raise ValueError(f"view file argument points to missing file: {include_path}")
        include_contents.append(include_path.read_text(encoding="utf-8").strip())
    return include_contents


def _normalize_view_include(include_text: str) -> list[str]:
    stripped = dedent(include_text).strip()
    if not stripped:
        return []

    include_lines = stripped.splitlines()
    first_non_empty = next((line.strip() for line in include_lines if line.strip()), "")
    last_non_empty = next(
        (line.strip() for line in reversed(include_lines) if line.strip()),
        "",
    )

    # If the include is a full "views { ... }" block, unwrap it so only
    # the inner view declarations are inserted into the generated views block.
    if first_non_empty == "views {" and last_non_empty == "}":
        return include_lines[1:-1]
    return include_lines


def _normalize_class_types(spec: dict[str, Any]) -> tuple[list[str], dict[str, Any]]:
    layers = spec.get("layers")
    class_types = spec.get("classTypes")

    if isinstance(layers, dict):
        if not layers:
            raise ValueError("'layers' must be a non-empty mapping.")

        normalized_class_types: dict[str, Any] = {}
        layer_order: list[str] = []

        for layer_name, class_type_list in layers.items():
            if not isinstance(layer_name, str) or not layer_name.strip():
                raise ValueError("Each layer key in 'layers' must be a non-empty string.")
            if not isinstance(class_type_list, list) or not class_type_list:
                raise ValueError(
                    f"layers.{layer_name} must be a non-empty list of class type identifiers."
                )
            layer_order.append(layer_name)

            for class_type_key in class_type_list:
                if not isinstance(class_type_key, str) or not class_type_key.strip():
                    raise ValueError(
                        f"layers.{layer_name} entries must be non-empty class type identifiers."
                    )
                _validate_identifier(class_type_key, context="class type key")
                if class_type_key in normalized_class_types:
                    existing_layer = normalized_class_types[class_type_key]["layer"]
                    raise ValueError(
                        f"Class type '{class_type_key}' is declared in multiple layers: "
                        f"'{existing_layer}' and '{layer_name}'."
                    )
                normalized_class_types[class_type_key] = {
                    "name": _derive_display_name(class_type_key),
                    "layer": layer_name,
                    "tags": [_derive_tag_name(class_type_key)],
                }

        return layer_order, normalized_class_types

    if not isinstance(layers, list) or not layers:
        raise ValueError(
            "'layers' must be either a non-empty list (legacy format) or a non-empty "
            "mapping of layer -> class type list (recommended format)."
        )
    for layer in layers:
        if not isinstance(layer, str) or not layer.strip():
            raise ValueError("Each layer in 'layers' must be a non-empty string.")

    if not isinstance(class_types, dict) or not class_types:
        raise ValueError(
            "'classTypes' must be a non-empty mapping when using legacy list-based 'layers'."
        )
    for class_key, class_meta in class_types.items():
        if not isinstance(class_key, str):
            raise ValueError("Each class type key must be a string.")
        _validate_identifier(class_key, context="class type key")
        if not isinstance(class_meta, dict):
            raise ValueError(
                f"classTypes.{class_key} must be an object containing at least 'name' and 'layer'."
            )
        class_name = class_meta.get("name")
        class_layer = class_meta.get("layer")
        if not isinstance(class_name, str) or not class_name.strip():
            raise ValueError(f"classTypes.{class_key}.name must be a non-empty string.")
        if not isinstance(class_layer, str) or not class_layer.strip():
            raise ValueError(f"classTypes.{class_key}.layer must be a non-empty string.")
        if class_layer not in layers:
            raise ValueError(
                f"classTypes.{class_key}.layer references unknown layer '{class_layer}'. "
                "Allowed values come only from 'layers'."
            )
        tags = class_meta.get("tags")
        if tags is not None:
            if not isinstance(tags, list) or any(
                not isinstance(tag, str) or not tag.strip() for tag in tags
            ):
                raise ValueError(
                    f"classTypes.{class_key}.tags must be a list of non-empty strings."
                )

    return layers, class_types


def _normalize_relationships(relationships: Any) -> list[dict[str, str]]:
    if not isinstance(relationships, list):
        raise ValueError("'relationships' must be a list.")

    normalized: list[dict[str, str]] = []
    for index, edge in enumerate(relationships):
        if isinstance(edge, dict):
            source = edge.get("from")
            relation_type = edge.get("type")
            target = edge.get("to")
            if not all(isinstance(value, str) and value.strip() for value in (source, relation_type, target)):
                raise ValueError(
                    f"relationships[{index}] object form must include non-empty string "
                    "'from', 'type', and 'to' fields."
                )
            normalized.append({"from": source, "type": relation_type, "to": target})
            continue

        if isinstance(edge, str):
            parsed = re.fullmatch(
                r"\s*([A-Za-z_][A-Za-z0-9_]*)\s*--([A-Za-z_][A-Za-z0-9_]*)->\s*([A-Za-z_][A-Za-z0-9_]*)\s*",
                edge,
            )
            if not parsed:
                raise ValueError(
                    f"relationships[{index}] string form is invalid: '{edge}'. "
                    "Expected format: source --relationType-> target"
                )
            source, relation_type, target = parsed.groups()
            normalized.append({"from": source, "type": relation_type, "to": target})
            continue

        raise ValueError(
            f"relationships[{index}] must be either an object or a shorthand string."
        )

    return normalized


def normalize_and_validate_spec(spec: dict[str, Any]) -> dict[str, Any]:
    relationship_types = spec.get("relationshipTypes")
    layers, class_types = _normalize_class_types(spec)
    relationships = _normalize_relationships(spec.get("relationships"))

    if not isinstance(relationship_types, dict) or not relationship_types:
        raise ValueError("'relationshipTypes' must be a non-empty mapping.")
    for rel_key, rel_meta in relationship_types.items():
        if not isinstance(rel_key, str):
            raise ValueError("Each relationship type key must be a string.")
        _validate_identifier(rel_key, context="relationship type key")
        if not isinstance(rel_meta, dict):
            raise ValueError(
                f"relationshipTypes.{rel_key} must be an object with at least a description."
            )
        description = rel_meta.get("description")
        if not isinstance(description, str) or not description.strip():
            raise ValueError(
                f"relationshipTypes.{rel_key}.description must be a non-empty string."
            )
        tags = rel_meta.get("tags")
        if tags is not None:
            if not isinstance(tags, list) or any(
                not isinstance(tag, str) or not tag.strip() for tag in tags
            ):
                raise ValueError(
                    f"relationshipTypes.{rel_key}.tags must be a list of non-empty strings."
                )

    for index, edge in enumerate(relationships):
        source = edge["from"]
        relation_type = edge["type"]
        target = edge["to"]
        if source not in class_types:
            raise ValueError(
                f"relationships[{index}].from must reference an existing class type key."
            )
        if target not in class_types:
            raise ValueError(
                f"relationships[{index}].to must reference an existing class type key."
            )
        if relation_type not in relationship_types:
            raise ValueError(
                f"relationships[{index}].type references unknown relationship type "
                f"'{relation_type}'. Allowed values come only from 'relationshipTypes'."
            )

    views = spec.get("views")
    if views is not None:
        if not isinstance(views, dict):
            raise ValueError("'views' must be an object when provided.")
        default_view_flag = views.get("generateDefaultComponentView")
        if default_view_flag is not None and not isinstance(default_view_flag, bool):
            raise ValueError("'views.generateDefaultComponentView' must be a boolean.")

    return {
        "workspace": spec.get("workspace") or {},
        "views": views or {},
        "layers": layers,
        "relationshipTypes": relationship_types,
        "classTypes": class_types,
        "relationships": relationships,
    }


def render_dsl(spec: dict[str, Any], *, view_includes: list[str]) -> str:
    workspace = spec.get("workspace") or {}
    workspace_name = workspace.get("name", "Class Type Dependencies")
    system_name = workspace.get("systemName", "System")
    service_name = workspace.get("serviceName", "Container")
    view_name = workspace.get("viewName", "ClassTypeView")
    views_settings = spec.get("views") or {}
    generate_default_component_view = views_settings.get(
        "generateDefaultComponentView", True
    )

    layers: list[str] = spec["layers"]
    relationship_types: dict[str, Any] = spec["relationshipTypes"]
    class_types: dict[str, Any] = spec["classTypes"]
    relationships: list[dict[str, str]] = spec["relationships"]

    grouped_class_keys: dict[str, list[str]] = defaultdict(list)
    for class_key, class_meta in class_types.items():
        grouped_class_keys[class_meta["layer"]].append(class_key)

    lines: list[str] = []
    lines.append(f"workspace {_quote(workspace_name)} {{")
    lines.append("")
    lines.append("    model {")
    lines.append("        archetypes {")
    lines.append("            microservice = container {")
    lines.append('                tags "Microservice"')
    lines.append("            }")
    lines.append("")
    lines.append("            classType = component {")
    lines.append('                tags "Class Type"')
    lines.append("            }")
    lines.append("")

    for class_key, class_meta in class_types.items():
        lines.append(f"            {class_key} = component {{")
        tags = ["Class Type", class_meta["layer"]]
        tags.extend(class_meta.get("tags", []))
        tags_rendered = " ".join(_quote(tag) for tag in tags)
        lines.append(f"                tags {tags_rendered}")
        lines.append("            }")
        lines.append("")

    for relation_key, relation_meta in relationship_types.items():
        lines.append(f"            {relation_key} = -> {{")
        lines.append(f"                description {_quote(relation_meta['description'])}")
        tags = relation_meta.get("tags") or [relation_meta["description"]]
        tags_rendered = " ".join(_quote(tag) for tag in tags)
        lines.append(f"                tags {tags_rendered}")
        lines.append("            }")
        lines.append("")

    lines.append("        }")
    lines.append(f"        platform = softwareSystem {_quote(system_name)} {{")
    lines.append(f"            ms = microservice {_quote(service_name)} {{")
    lines.append("")

    for layer in layers:
        lines.append(f"                group {_quote(layer)} {{")
        for class_key in grouped_class_keys.get(layer, []):
            class_name = class_types[class_key]["name"]
            lines.append(f"                    {class_key} = {class_key} {_quote(class_name)}")
        lines.append("                }")
        lines.append("")

    for edge in relationships:
        lines.append(f"                {edge['from']} --{edge['type']}-> {edge['to']}")

    lines.append("            }")
    lines.append("        }")
    lines.append("    }")
    lines.append("")
    lines.append("    views {")
    if generate_default_component_view:
        lines.append(f"        component ms {_quote(view_name)} {{")
        lines.append("            include *")
        lines.append("            autoLayout tb 450 250")
        lines.append("        }")
    for include_text in view_includes:
        normalized_lines = _normalize_view_include(include_text)
        if not normalized_lines:
            continue
        lines.append("")
        for include_line in normalized_lines:
            lines.append(f"        {include_line}")
    lines.append("    }")
    lines.append("}")
    lines.append("")
    return "\n".join(lines)


def parse_args(argv: list[str]) -> argparse.Namespace:
    parser = argparse.ArgumentParser(
        description=(
            "Generate Structurizr DSL from a simplified class-type definition YAML."
        )
    )
    parser.add_argument(
        "input",
        type=Path,
        help="Path to input YAML specification.",
    )
    parser.add_argument(
        "output",
        type=Path,
        help="Path where generated Structurizr DSL should be written.",
    )
    parser.add_argument(
        "--view-file",
        action="append",
        default=[],
        help=(
            "Path to an external view snippet file to inject. "
            "Can be provided multiple times. "
            "Relative paths are resolved from current working directory."
        ),
    )
    parser.add_argument(
        "--replace-view-files",
        action="store_true",
        help=(
            "Use only --view-file entries and ignore views.includeFiles from YAML."
        ),
    )
    return parser.parse_args(argv)


def main(argv: list[str]) -> int:
    args = parse_args(argv)
    spec = load_spec(args.input)
    normalized_spec = normalize_and_validate_spec(spec)
    yaml_view_includes = resolve_view_includes(spec=spec, input_path=args.input.resolve())
    cli_view_includes = resolve_view_includes_from_paths(
        include_files=args.view_file,
    )
    if args.replace_view_files:
        view_includes = cli_view_includes
    else:
        view_includes = [*yaml_view_includes, *cli_view_includes]
    dsl = render_dsl(normalized_spec, view_includes=view_includes)
    args.output.write_text(dsl, encoding="utf-8")
    return 0


if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
