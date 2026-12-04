# Banking Management

Локальное Laravel/Filament-приложение для получения выписок ФОП из Monobank,
группировки операций по контрагентам и формирования XLSX/PDF-отчётов.

## Быстрый запуск

Требуется Docker с Compose plugin. На macOS можно использовать OrbStack или
Docker Desktop, на Linux — Docker Engine.

```bash
git clone git@github.com:scherbak-electronics/banking-management.git
cd banking-management
./bin/setup
docker compose exec app php artisan make:filament-user
```

После запуска админ-панель доступна по адресу
<http://localhost:8090/admin>. Токен Monobank добавляется в самой админ-панели и
не хранится в репозитории.

Подробные команды и рекомендации приведены ниже.

## Эксплуатация через Docker

Локальные PHP и Composer не нужны: приложение запускается в Docker-контейнерах.
На macOS перед запуском убедитесь, что работает OrbStack или Colima.

```bash
docker compose up -d
docker compose ps
```

При первом запуске контейнер `init` автоматически устанавливает зависимости,
создаёт `.env` и `APP_KEY`, а также применяет миграции до запуска приложения.

После получения обновлений из Git используйте:

```bash
git pull
./bin/update
```

Скрипт синхронизирует `vendor` с актуальным `composer.lock`, применит миграции и
перезапустит сервисы. Это предотвращает ошибки старого Composer autoloader после
добавления или удаления PHP-пакетов.

Админ-панель доступна по адресу <http://localhost:8090/admin>.

Полезные команды:

```bash
docker compose logs -f app nginx
docker compose restart
docker compose down
```

`docker compose down` останавливает контейнеры, но сохраняет данные PostgreSQL
и Redis в Docker volumes. Не используйте `docker compose down -v`, если данные
нужно сохранить: эта команда удаляет локальные volumes.

Проверка состояния после перезапуска:

```bash
docker compose ps
docker compose logs --tail=100 app nginx postgres redis
```

Команды Laravel, если они понадобятся для обслуживания, выполняются только
внутри контейнера приложения:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan optimize:clear
```

## Сервисы

- Laravel 13 / PHP 8.4 FPM
- Filament 5
- nginx
- PostgreSQL 17
- Redis 7
- отдельные контейнеры очереди и планировщика

Исходный код монтируется в контейнеры, поэтому локальные изменения сразу видны
в приложении. PostgreSQL и Redis используют постоянные Docker volumes.
