UID := $(shell id -u)
GID := $(shell id -g)

export UID
export GID

up:
	UID=$(UID) GID=$(GID) docker compose up -d --build

down:
	docker compose down

logs:
	docker compose logs -f --tail=200

bash:
	docker compose exec app bash

init:
	# создаём новый проект Laravel внутрь текущей папки
	docker compose run --rm app bash -lc "composer create-project laravel/laravel . && composer config allow-plugins.dealerdirect/phpcodesniffer-composer-installer true || true"

env:
	cp -n .env.example.docker .env || true
	docker compose exec app php -r "file_exists('.env') || copy('.env.example', '.env');"
	docker compose exec app php artisan key:generate

migrate:
	docker compose exec app php artisan migrate

npm:
	docker compose exec app bash -lc "npm i && npm run build"

perm:
	sudo chown -R $(UID):$(GID) .
	docker compose exec app bash -lc "mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache && chmod -R ug+rw storage bootstrap/cache"

fresh: down up init env perm migrate npm

