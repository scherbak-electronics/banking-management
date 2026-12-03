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

Подробные команды и рекомендации: [docs/SETUP.md](docs/SETUP.md).

## Сервисы

- Laravel 13 / PHP 8.4 FPM
- Filament 5
- nginx
- PostgreSQL 17
- Redis 7
- отдельные контейнеры очереди и планировщика

Исходный код монтируется в контейнеры, поэтому локальные изменения сразу видны
в приложении. PostgreSQL и Redis используют постоянные Docker volumes.
