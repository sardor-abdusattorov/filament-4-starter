@echo off
echo Installing project...

if not exist .env copy .env.example .env

docker compose up -d --build

docker compose exec app composer install

call npm ci

docker compose exec app php artisan key:generate

docker compose exec app php artisan storage:link

call npm run build

docker compose exec app php artisan project:init

echo.
echo Done! Open: http://localhost/admin
pause
