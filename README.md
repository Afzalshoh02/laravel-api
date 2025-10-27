# 🚀 Laravel Enterprise API

Профессиональное REST API для управления продажами, заказами, складами и доходами с использованием **Clean Architecture** и **Domain-Driven Design**.

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge\&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge\&logo=php)
![Docker](https://img.shields.io/badge/Docker-Enabled-2496ED?style=for-the-badge\&logo=docker)
![Swagger](https://img.shields.io/badge/Documentation-Swagger-85EA2D?style=for-the-badge\&logo=swagger)

---

## 📋 Содержание

* [Архитектура](#-архитектура)
* [Быстрый старт](#-быстрый-старт)
* [Безопасность](#-безопасность)
* [API Endpoints](#-api-endpoints)
* [Примеры запросов](#-примеры-запросов)
* [Структура ответа](#-структура-ответа)
* [Разработка](#-разработка)
* [Troubleshooting](#-troubleshooting)

---

## 🏗️ Архитектура

Проект построен по принципам **Clean Architecture** с четким разделением на слои:

| Слой               | Описание                     | Компоненты                          |
| ------------------ | ---------------------------- | ----------------------------------- |
| **Domain**         | Бизнес-логика и правила      | Entities, Value Objects, Interfaces |
| **Application**    | Use Cases и workflow         | DTOs, Services, CQRS                |
| **Infrastructure** | Внешние системы и фреймворки | Repositories, Eloquent, HTTP        |
| **Presentation**   | API и представление данных   | Controllers, Resources, Requests    |

---

## 🚀 Быстрый старт

### Предварительные требования

* Docker & Docker Compose
* PHP 8.2+
* Composer

### Установка за 5 минут

```bash
# 1. Клонирование репозитория
git clone <repository-url>
cd laravel-api

# 2. Настройка окружения
cp .env.example .env

# 3. Запуск контейнеров
docker-compose up -d

# 4. Настройка приложения
docker-compose exec app bash

# Внутри контейнера:
composer install

# Генерация надежного API ключа
php artisan key:generate --show
# Скопируйте вывод и добавьте в .env как API_KEY

# Настройка базы данных
php artisan migrate
php artisan db:seed

# Генерация документации
php artisan l5-swagger:generate

exit
```

---

## 🔐 Безопасность

### Аутентификация API

Все endpoints требуют аутентификации через секретный ключ в query-параметре:

API Key: `sk_live_xyz123_ABC456_789def_GHI012_JKL345_MNO678_PQR901_STU234`

```bash
curl -X GET "http://localhost:8000/api/v1/sales?dateFrom=2024-01-01&dateTo=2024-12-31&key=ВАШ_СЕКРЕТНЫЙ_КЛЮЧ"
```

---

## 📚 API Endpoints

### 📊 Sales (Продажи)

* **GET** `/api/v1/sales` – Получить список продаж с фильтрацией по дате, клиенту и статусу.

**Параметры:**

| Параметр | Обязательный | Описание                                    |
| -------- | ------------ | ------------------------------------------- |
| dateFrom | ✅            | Начальная дата (Y-m-d)                      |
| dateTo   | ✅            | Конечная дата (Y-m-d)                       |
| page     | ❌            | Номер страницы (по умолчанию 1)             |
| limit    | ❌            | Лимит записей (макс. 500, по умолчанию 500) |
| key      | ✅            | Секретный API ключ                          |

---

### 📦 Orders (Заказы)

* **GET** `/api/v1/orders` – Получить список заказов с фильтрацией по статусу и дате создания.

**Параметры:** аналогично Sales endpoint.

---

### 🏪 Stocks (Склады)

* **GET** `/api/v1/stocks` – Получить текущие остатки на складах.

**Параметры:**

| Параметр | Обязательный | Описание             |
| -------- | ------------ | -------------------- |
| dateFrom | ✅            | Текущая дата (Y-m-d) |
| page     | ❌            | Номер страницы       |
| limit    | ❌            | Лимит записей        |
| key      | ✅            | Секретный API ключ   |

---

### 💰 Incomes (Доходы)

* **GET** `/api/v1/incomes` – Получить список доходов с фильтрацией по дате и источнику.

**Параметры:** аналогично Sales endpoint.

---

## 🎯 Полезные команды

```bash
# Войти в контейнер
docker-compose exec app bash

# Миграции
php artisan migrate
php artisan migrate:refresh --seed

# Генерация документации
php artisan l5-swagger:generate

# Очистка кэша
php artisan config:clear
php artisan cache:clear
php artisan route:clear

# Просмотр маршрутов
php artisan route:list

# Анализ кода
./vendor/bin/phpstan analyse
```

---

## 📋 Примеры запросов

Пример получения продаж за период:

```bash
curl -X GET "http://localhost:8000/api/v1/sales?dateFrom=2024-01-01&dateTo=2024-12-31&key=ВАШ_СЕКРЕТНЫЙ_КЛЮЧ"
```

Пример получения заказов:

```bash
curl -X GET "http://localhost:8000/api/v1/orders?status=pending&key=ВАШ_СЕКРЕТНЫЙ_КЛЮЧ"
```

Пример получения остатков на складах:

```bash
curl -X GET "http://localhost:8000/api/v1/stocks?dateFrom=2024-10-27&key=ВАШ_СЕКРЕТНЫЙ_КЛЮЧ"
```

---

## 🗃️ Структура ответа

Все ответы имеют единый формат:

```json
{
  "success": true,
  "data": [...],
  "meta": {
    "page": 1,
    "limit": 50,
    "total": 100
  },
  "message": "Запрос выполнен успешно"
}
```

---

## 🛠️ Разработка

* Использовать **Clean Architecture** и **DDD**
* Сервисы и репозитории должны быть разделены по слоям
* Контроллеры не должны содержать бизнес-логику
* Все API должны быть документированы через Swagger

---

## 🐛 Troubleshooting

* Очистка кэша и конфигурации:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

* Генерация документации:

```bash
php artisan l5-swagger:generate
```

* Проверка маршрутов:

```bash
php artisan route:list
```
