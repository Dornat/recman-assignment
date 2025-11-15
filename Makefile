# Set the docker compose command here.
# Change to 'docker-compose' if you prefer the legacy CLI, or set via environment: make DC=docker-compose install
DC ?= docker compose

.DEFAULT_GOAL := help

.PHONY: up down install migrate restart logs ps exec help

up: ## Run docker compose up -d
	@$(DC) up -d

down: ## Run docker compose down
	@$(DC) down

install: up migrate ## Install the app and run migrations

migrate: ## Run migrations
	@$(DC) exec app php app/Core/Migrate.php

restart: ## Run docker compose restart
	@$(DC) restart

logs: ## Run docker compose logs -f
	@$(DC) logs -f

ps: ## Run docker compose ps with formatted output
	@$(DC) ps --format table"{{.Name}}\t{{.Ports}}\t{{.Service}}\t{{.Status}}"

exec: ## Enter inside the app container
	@$(DC) exec app sh

help: ## Show this help message
	@echo "Usage: make [target]"
	@echo ""
	@echo "Available targets:"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2}'
