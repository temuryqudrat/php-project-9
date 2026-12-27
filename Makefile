PORT ?= 8000

.PHONY: setup install build build-css start lint

setup: build-css

install:
	composer install
	npm ci

build: build-css

build-css: install
	npm run build:css

start:
	PHP_CLI_SERVER_WORKERS=5 php -S 0.0.0.0:$(PORT) -t public

lint:
	vendor/bin/phpcs --standard=PSR12 public src templates
