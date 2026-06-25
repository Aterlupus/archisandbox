SCRIPT := scripts/generate_structurizr.py
DIAGRAM_DIR := diagram
GENERATED_DIR := generated

DEFAULT_INPUT := $(DIAGRAM_DIR)/class_types.yaml
DEFAULT_OUTPUT := $(GENERATED_DIR)/generated.dsl

RISE_INPUT := $(DIAGRAM_DIR)/class_types_rise.yaml
RISE_OUTPUT := $(GENERATED_DIR)/generated_rise.dsl

COMPOSE ?= docker compose
SERVICE := generator

# Pass host uid/gid into compose so generated files keep correct ownership.
export UID := $(shell id -u)
export GID := $(shell id -g)

# Run a one-off command in the generator service.
COMPOSE_RUN := $(COMPOSE) run --rm $(SERVICE)

.PHONY: help build generate generate-rise generate-file generate-all shell clean

help:
	@echo "Available targets:"
	@echo "  make build         # Build the Docker image via compose"
	@echo "  make generate      # Generate DSL from $(DEFAULT_INPUT) (in container)"
	@echo "  make generate-rise # Generate DSL from $(RISE_INPUT) (in container)"
	@echo "  make generate-file INPUT=diagram/foo.yaml OUTPUT=generated/foo.dsl"
	@echo "  make generate-all  # Run both generation targets (in container)"
	@echo "  make shell         # Open an interactive shell in the container"
	@echo "  make clean         # Remove generated DSL files"

build:
	$(COMPOSE) build

generate: build
	$(COMPOSE_RUN) python3 $(SCRIPT) $(DEFAULT_INPUT) $(DEFAULT_OUTPUT)

generate-rise: build
	$(COMPOSE_RUN) python3 $(SCRIPT) $(RISE_INPUT) $(RISE_OUTPUT)

generate-file: build
	@test -n "$(INPUT)" || (echo "Missing INPUT=path/to/input.yaml" && exit 1)
	@test -n "$(OUTPUT)" || (echo "Missing OUTPUT=path/to/output.dsl" && exit 1)
	$(COMPOSE_RUN) python3 $(SCRIPT) $(INPUT) $(OUTPUT)

generate-all: generate generate-rise

bash: build
	$(COMPOSE_RUN) bash

clean:
	rm -f $(DEFAULT_OUTPUT) $(RISE_OUTPUT)
