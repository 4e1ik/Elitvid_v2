.PHONY: init app db-import test-db test lint audit test-frontend lighthouse lighthouse-baseline

# Неинтерактивный запуск в контейнере PHP и в контейнере браузера (профиль tools)
APP = docker exec -e XDEBUG_MODE=off -w /var/www/html php_elitvid
PW = docker compose run --rm playwright

# Контейнеры, база elitvid_db, импорт дампа и подготовка Laravel
init:
	bash scripts/init.sh

# Подключение к контейнеру с PHP-FPM
app:
	docker exec -it php_elitvid bash

# Импорт SQL файла в базу данных (использует cr48940_elitvid_ordered.sql)
db-import:
	@if [ ! -f cr48940_elitvid_ordered.sql ]; then \
		echo "Файл cr48940_elitvid_ordered.sql не найден. Создайте его из cr48940_elitvid.sql"; \
		exit 1; \
	fi
	cat cr48940_elitvid_ordered.sql | docker exec -i elitvid_db mysql -uroot -proot elitvid_db
	@echo "Импорт завершен успешно!"

# Пустая база elitvid_testing для phpunit (phpunit.xml направляет тесты туда)
test-db:
	docker exec elitvid_db mysql -uroot -proot -e "CREATE DATABASE IF NOT EXISTS elitvid_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"

# Весь набор PHPUnit (база elitvid_testing)
test:
	$(APP) ./vendor/bin/phpunit

# Стиль изменённых файлов и статический анализ с базовой линией (phpstan-baseline.neon)
lint:
	$(APP) ./vendor/bin/pint --test --dirty
	$(APP) ./vendor/bin/phpstan analyse --no-progress --memory-limit=1G


# Уязвимости зависимостей: падает только на новых (известные — composer.json audit.ignore и tests/known-npm-advisories.json)
audit:
	$(APP) composer audit
	$(APP) node scripts/npm-audit.mjs

# Вёрстка ключевых страниц на 320/768/1440 (tests/visual); скриншоты — tests/visual/screenshots/
test-frontend:
	$(PW) npx playwright test

# Оценка Lighthouse против базовой линии tests/visual/lighthouse-baseline.json
lighthouse:
	$(PW) node tests/visual/lighthouse.mjs

# Перезаписать базовую линию Lighthouse (только когда ухудшение согласовано или страница новая)
lighthouse-baseline:
	$(PW) node tests/visual/lighthouse.mjs --baseline
