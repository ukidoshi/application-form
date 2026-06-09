# Адаптивный блок услуг + форма заявки

Laravel + Blade + Tailwind. Docker (Sail) + MySQL.

## Требования

- Docker
- Composer

## Развёртывание

```bash
composer install
cp .env.example .env
php artisan key:generate

./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed

npm install
npm run build
```

Приложение: **http://localhost**

<hr>
