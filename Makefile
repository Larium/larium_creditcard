DC_RUN = docker compose run --rm php-cli

.DEFAULT_GOAL := help

.PHONY: help build install update tests shell

help: ## Show the available commands
	@grep -E '^[a-z-]+:.*## ' $(MAKEFILE_LIST) | awk -F ':.*## ' '{printf "%-10s %s\n", $$1, $$2}'

build: ## Build the Docker image
	docker compose build

install: ## Install Composer dependencies
	$(DC_RUN) composer install

update: ## Update Composer dependencies
	$(DC_RUN) composer update

tests: ## Run the test suite
	$(DC_RUN) composer run-script tests

shell: ## Open a shell in the container
	$(DC_RUN) bash
