# Laravel Repair Service

Простое веб-приложение для приёма и обработки заявок в ремонтную службу.

##  Запуск проекта

### Через Docker 

```bash
git clone <REPO_URL> laravel-repair-service
cd laravel-repair-service
docker compose up -d

# Установить зависимости и миграции
docker compose exec app composer install
docker compose exec app php artisan migrate --seed

Если два мастера одновременно пытаются взять одну заявку, один получит успех (200 OK), второй — отказ (409 Conflict).

Пример через curl:

# Терминал 1
curl -X POST http://localhost:8000/master/take/1 -d "master_id=2" &

# Терминал 2
curl -X POST http://localhost:8000/master/take/1 -d "master_id=3" &