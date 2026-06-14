COMPOSE ?= docker compose
SERVICE ?= php

.PHONY: help up up-build down restart build logs ps shell bash sh composer-install composer-update validate validate-all

help:
	@echo "Available targets:"
	@echo "  up               Start containers in background"
	@echo "  up-build         Build images and start containers"
	@echo "  down             Stop and remove containers"
	@echo "  restart          Restart containers"
	@echo "  build            Build images"
	@echo "  logs             Follow container logs"
	@echo "  ps               Show container status"
	@echo "  shell            Enter bash in $(SERVICE) container"
	@echo "  sh               Enter sh in $(SERVICE) container"
	@echo "  composer-install Install PHP dependencies in container"
	@echo "  composer-update  Update PHP dependencies in container"
	@echo "  validate         Run all docs validations in container"
	@echo "  validate-all     Run all docs validations in container"

up:
	$(COMPOSE) up -d

up-build:
	$(COMPOSE) up -d --build

down:
	$(COMPOSE) down

restart:
	$(COMPOSE) restart

build:
	$(COMPOSE) build

logs:
	$(COMPOSE) logs -f

ps:
	$(COMPOSE) ps

shell:
	$(COMPOSE) exec $(SERVICE) bash

bash: shell

sh:
	$(COMPOSE) exec $(SERVICE) sh

composer-install:
	$(COMPOSE) exec $(SERVICE) composer install

composer-update:
	$(COMPOSE) exec $(SERVICE) composer update

validate:
	$(COMPOSE) exec $(SERVICE) php scripts/validate-all.php

validate-all:
	$(COMPOSE) exec $(SERVICE) php scripts/validate-all.php
