PYTHON ?= python3
SCRIPT := scripts/generate_structurizr.py
DIAGRAM_DIR := diagram
GENERATED_DIR := generated

DEFAULT_INPUT := $(DIAGRAM_DIR)/class_types.yaml
DEFAULT_OUTPUT := $(GENERATED_DIR)/generated.dsl

RISE_INPUT := $(DIAGRAM_DIR)/class_types_rise.yaml
RISE_OUTPUT := $(GENERATED_DIR)/generated_rise.dsl

.PHONY: help generate generate-rise generate-all

help:
	@echo "Available targets:"
	@echo "  make generate      # Generate DSL from $(DEFAULT_INPUT)"
	@echo "  make generate-rise # Generate DSL from $(RISE_INPUT)"
	@echo "  make generate-all  # Run both generation targets"

generate:
	$(PYTHON) $(SCRIPT) $(DEFAULT_INPUT) $(DEFAULT_OUTPUT)

generate-rise:
	$(PYTHON) $(SCRIPT) $(RISE_INPUT) $(RISE_OUTPUT)

generate-all: generate generate-rise
