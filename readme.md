# Установка

Шаг 1:

```bash
cp .env.example .env && docker compose up --build -d
```

Шаг 2:

```bash
docker compose exec php cp .env.example .env && \
docker compose exec php composer install && \
docker compose exec php chmod -R 775 storage && \
docker compose exec php chmod -R 775 bootstrap/cache && \
docker compose exec php php artisan key:generate && \
docker compose exec php php artisan storage:link && \
docker compose exec php php artisan migrate
```

### Опционально, если появляется ошибка про permissions

```bash
sudo chown $USER:$USER app
```


