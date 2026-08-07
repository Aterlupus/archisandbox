PROJECT_NAME = aci
PHP_SERVICE = php
PYTHON_SERVICE = python
COMPOSE = docker compose
APP_PORT = 8080
TEST_DATABASE = aci_test

.DEFAULT_GOAL := help

.PHONY: help up stop down build bash ps init migrate clear-cache \
	phpunit-init phpunit phpunit-api phpunit-api-testdox \
	phpunit-coverage phpunit-coverage-app _phpunit-coverage \
	deptrac deptrac-src deptrac-api-tests \
	rector rector-dry check \
	python python-bash

## Show available commands and their descriptions
help:
	@echo "ACI Symfony backend — development commands"
	@echo ""
	@awk '/^## / { desc=substr($$0, 4); getline; if ($$0 ~ /^[a-zA-Z0-9_-]+:/) { sub(/:.*/, "", $$0); printf "  \033[36m%-22s\033[0m %s\n", $$0, desc } }' $(MAKEFILE_LIST) | sort

## Start containers in the background
up:
	$(COMPOSE) up -d

## Stop running containers without removing them
stop:
	$(COMPOSE) stop

## Stop and remove containers, networks, and default volumes
down:
	$(COMPOSE) down

## Build or rebuild Docker images
build:
	$(COMPOSE) build

## Open an interactive bash shell in the PHP container
bash:
	$(COMPOSE) exec $(PHP_SERVICE) bash

## Show container status
ps:
	$(COMPOSE) ps

## First-time setup: build, start, install deps, migrate, and init test DB
init:
	@test -f phpunit.xml || cp phpunit.dist.xml phpunit.xml
	$(COMPOSE) build
	$(MAKE) up
	$(COMPOSE) exec $(PHP_SERVICE) composer install
	$(COMPOSE) exec $(PHP_SERVICE) chmod -R 775 var
	$(MAKE) migrate
	$(MAKE) --no-print-directory -s phpunit-init
	@echo ""
	@status=$$(curl --silent --output /dev/null --write-out '%{http_code}' http://localhost:$(APP_PORT)); \
	if [ "$$status" != "000" ]; then \
		echo "✅ \033[1;32mAPP RUNNING\033[0m on http://localhost:$(APP_PORT) (HTTP $$status)\n"; \
	else \
		echo "❌ \033[1;31mAPP NOT RESPONDING\033[0m on http://localhost:$(APP_PORT)"; \
	fi

## Run Doctrine migrations against the dev database
migrate:
	$(COMPOSE) exec $(PHP_SERVICE) php bin/console doctrine:migrations:migrate --no-interaction

## Clear the Symfony application cache
clear-cache:
	$(COMPOSE) exec $(PHP_SERVICE) php bin/console cache:clear

## Create the test database and run migrations (internal prerequisite)
phpunit-init:
	$(COMPOSE) exec -T mysql mysql -uroot -proot -e "CREATE DATABASE IF NOT EXISTS \`$(TEST_DATABASE)\`; GRANT ALL PRIVILEGES ON \`$(TEST_DATABASE)\`.* TO 'admin'@'%'; FLUSH PRIVILEGES;"
	$(COMPOSE) exec -T $(PHP_SERVICE) php bin/console doctrine:migrations:migrate --no-interaction --env=test

## Run the full PHPUnit test suite
phpunit:
	$(MAKE) --no-print-directory -s phpunit-init
	$(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/phpunit

## Run API integration tests
phpunit-api:
	$(MAKE) --no-print-directory -s phpunit-init
	$(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/phpunit tests/Api

## Run API tests with human-readable testdox output
phpunit-api-testdox:
	$(MAKE) --no-print-directory -s phpunit-init
	$(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/phpunit tests/Api --testdox --no-progress

## Coverage profile "full": all of src → var/coverage/full_<datetime>/
phpunit-coverage:
	$(MAKE) --no-print-directory _phpunit-coverage COVERAGE_PROFILE=full

## Coverage profile "app": src without Shared/Core → var/coverage/app_<datetime>/
phpunit-coverage-app:
	$(MAKE) --no-print-directory _phpunit-coverage \
		COVERAGE_PROFILE=app \
		COVERAGE_CONFIG=phpunit.coverage-app.dist.xml

# Internal: COVERAGE_PROFILE required; COVERAGE_CONFIG optional (default phpunit.xml / dist)
_phpunit-coverage: COVERAGE_DIR := var/coverage/$(COVERAGE_PROFILE)_$(shell date +%Y-%m-%d_%H-%M-%S)
_phpunit-coverage:
	@test -n "$(COVERAGE_PROFILE)" || (echo "COVERAGE_PROFILE is required"; exit 1)
	$(MAKE) --no-print-directory -s phpunit-init
	@mkdir -p $(COVERAGE_DIR)/html
	$(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/phpunit \
		$(if $(COVERAGE_CONFIG),--configuration=$(COVERAGE_CONFIG)) \
		--coverage-html=$(COVERAGE_DIR)/html \
		--coverage-clover=$(COVERAGE_DIR)/clover.xml \
		--coverage-text=$(COVERAGE_DIR)/coverage.txt
	@$(COMPOSE) exec -T $(PHP_SERVICE) chown -R "$(shell id -u):$(shell id -g)" var/coverage
	@echo "Coverage reports [$(COVERAGE_PROFILE)]: $(COVERAGE_DIR)/ (html/, clover.xml, coverage.txt)"

## Run all Deptrac analyses
deptrac: deptrac-src deptrac-api-tests

## Analyse source layer dependencies
deptrac-src:
	$(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/deptrac analyse --config-file=deptrac-src.yaml --fail-on-uncovered

## Analyse API test layer dependencies
deptrac-api-tests:
	$(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/deptrac analyse --config-file=deptrac-api-tests.yaml --fail-on-uncovered

## Run Rector and apply refactorings
rector:
	$(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/rector process

## Run Rector in dry-run mode (report only, no writes)
rector-dry:
	$(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/rector process --dry-run

## Run all quality checks (OK/FAIL only; full tool output on failure)
check:
	@status=0; \
	run() { \
		name="$$1"; shift; \
		if out=$$("$$@" 2>&1); then \
			printf '  \033[32mOK\033[0m    %s\n' "$$name"; \
		else \
			printf '  \033[31mFAIL\033[0m  %s\n' "$$name"; \
			printf '%s\n' "$$out"; \
			status=1; \
		fi; \
	}; \
	run deptrac-src $(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/deptrac analyse \
		--config-file=deptrac-src.yaml --fail-on-uncovered --no-progress; \
	run deptrac-api-tests $(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/deptrac analyse \
		--config-file=deptrac-api-tests.yaml --fail-on-uncovered --no-progress; \
	run rector-dry $(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/rector process \
		--dry-run --no-progress-bar; \
	run lint-container $(COMPOSE) exec -T $(PHP_SERVICE) php bin/console lint:container; \
	run lint-yaml $(COMPOSE) exec -T $(PHP_SERVICE) php bin/console lint:yaml config --parse-tags; \
	$(MAKE) --no-print-directory -s phpunit-init >/dev/null 2>&1; \
	run phpunit $(COMPOSE) exec -T $(PHP_SERVICE) ./vendor/bin/phpunit --no-progress; \
	if [ $$status -eq 0 ]; then \
		printf '\n\033[32mAll checks passed.\033[0m\n'; \
	else \
		printf '\n\033[31mSome checks failed.\033[0m\n'; \
	fi; \
	exit $$status

## Run python3 in the tooling container (ARGS=… required; workdir = aci root)
python:
	$(COMPOSE) --profile tools run --rm -T -u "$(shell id -u):$(shell id -g)" $(PYTHON_SERVICE) python3 $(ARGS)

## Open an interactive bash shell in the python tooling container
python-bash:
	$(COMPOSE) --profile tools run --rm -u "$(shell id -u):$(shell id -g)" $(PYTHON_SERVICE) bash
