# Post CRUD API (Laravel 10/11 + Sanctum + Swagger)

## 🚀 Развёртывание

### 1. Клонирование и установка
```bash

cd post_crud

composer install
cp .env.example .env
php artisan key:generate
```

### 2. Настройка окружения
В `.env` пропиши подключение к БД (MySQL) и базовый URL:
```env
APP_NAME=PostCRUD
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=post_crud
DB_USERNAME=root
DB_PASSWORD=secret
```

### 3. Docker (пример)
В проект уже встроен `docker-compose.yml`. Запуск:
```bash
docker compose up -d
```

После старта контейнеров выполни:
```bash
docker compose exec app php artisan migrate --seed
```

### 4. Sanctum
Установлен **Laravel Sanctum** для аутентификации через Bearer-токены.  
При регистрации/логине возвращается `token`, который нужно передавать в заголовках:
```
Authorization: Bearer {token}
```

---

## 📚 Что реализовано

- 🔐 **Auth**: регистрация, логин, текущий пользователь, логаут.
- 📝 **Posts**: CRUD постов с проверкой политик (`update`, `delete` только для владельца).
- 💬 **Comments**: CRUD комментариев (также только для владельцев).
- ⚖️ **Policies**: автоматическая проверка доступа.
- ⚠️ **Глобальная обработка ошибок**:
  - `401` — Не авторизован,
  - `403` — Доступ запрещён,
  - `404` — Ресурс не найден,
  - `422` — Ошибка валидации.
- 🧪 **Feature-тесты** (Pest) для Auth, Posts, Comments.
- 📖 **Swagger-документация** через [L5-Swagger](https://github.com/DarkaOnLine/L5-Swagger).

---

## 📖 Документация API (Swagger)

После запуска проекта Swagger доступен по адресу:

👉 [http://localhost:8000/api/documentation](http://localhost:8000/api/documentation)

Там можно:
- просматривать все эндпоинты,
- авторизоваться через Bearer-токен,
- выполнять запросы прямо из браузера.

---

## 🧪 Тестирование

В проект включены feature-тесты. Запуск:
```bash
# все тесты
php artisan test

# или через Pest
./vendor/bin/pest
```

---

## 📂 Основные директории

- `app/Http/Controllers/Api` — контроллеры (Auth, Post, Comment)
- `app/Services/Post` — бизнес-логика для постов
- `app/Policies` — политики доступа
- `app/Swagger` — аннотации OpenAPI
- `tests/Feature` — feature-тесты API
