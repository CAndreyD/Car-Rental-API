# Car Rental API

## Описание проекта

REST API для учёта служебных автомобилей и водителей. Позволяет сотрудникам бронировать автомобили по категориям комфорта, доступным для их позиции. Административная часть отображает актуальные свободные автомобили на выбранное время.

**Технологии:**

* PHP 8.x / Laravel 12
* MySQL
* JWT-аутентификация (tymon/jwt-auth)
* Docker (опционально)

---

## Установка

### 1. Клонирование репозитория

```bash
git clone https://github.com/yourusername/warehouse-api.git
cd warehouse-api
```

### 2. Установка зависимостей

```bash
composer install
```

### 3. Настройка окружения

Скопируйте `.env.example` в `.env` и настройте базу данных:

```bash
cp .env.example .env
```

Пример настроек:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warehouse
DB_USERNAME=root
DB_PASSWORD=secret
```

### 4. Генерация ключа приложения

```bash
php artisan key:generate
```

### 5. Настройка JWT

```bash
php artisan jwt:secret
```

### 6. Миграции и сиды

Запуск миграций:

```bash
php artisan migrate
```

Запуск сидов:

```bash
php artisan db:seed
```

**Важно:**

* Проверьте, что тестовый `Booking` создаёт занятую машину на правильное время.

---

## API

### Аутентификация

#### Регистрация

`POST /api/register`

```json
{
  "name": "Иван Иванов",
  "email": "ivan@example.com",
  "password": "password",
  "password_confirmation": "password",
  "position_id": 1
}
```

#### Логин

`POST /api/login`

```json
{
  "email": "ivan@example.com",
  "password": "password"
}
```

#### Текущий пользователь

`GET /api/me`
Header: `Authorization: Bearer {token}`

---

### Доступные автомобили

`GET /api/available-cars?start=2025-11-02 10:00:00&end=2025-11-02 14:00:00&model=BMW`

**Параметры:**

* `start` — дата и время начала бронирования (обязательный)
* `end` — дата и время окончания бронирования (обязательный)
* `model` — фильтр по модели (необязательный)

Возвращает список свободных автомобилей, доступных для позиции текущего пользователя.

---

## Структура базы данных (основные таблицы)

| Таблица                   | Основные поля                             |
| ------------------------- | ----------------------------------------- |
| users                     | id, name, email, password, position_id    |
| positions                 | id, name                                  |
| comfort_categories        | id, name                                  |
| position_comfort_category | связь «позиция ↔ категории комфорта»      |
| drivers                   | id, name                                  |
| cars                      | id, model, driver_id, comfort_category_id |
| bookings                  | id, user_id, car_id, start_time, end_time |

---

## Что нужно проверить после сидов

* Каждая машина имеет водителя и категорию комфорта.
* Тестовый `Booking` создаёт занятую машину на правильное время.
* Позиции сотрудников имеют правильные категории комфорта.
