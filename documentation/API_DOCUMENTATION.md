# API Documentation v1

Полная документация REST API для ShoppingList Backend.

## Базовый URL
```
http://localhost:8000/api/v1
```

## Аутентификация

API использует **Laravel Sanctum** для аутентификации через токены. Все защищенные эндпоинты требуют токен доступа в заголовке `Authorization`.

### Получение токена
Токены создаются через админ-панель (`/admin`) или профиль пользователя (`/profile`). API токены имеют срок действия **30 дней** по умолчанию.

### Использование токена
Передавайте токен в заголовке `Authorization`:
```http
Authorization: Bearer {your-api-token}
```

### Пример запроса
```bash
curl -X GET http://localhost:8000/api/v1/worksheets \
  -H "Authorization: Bearer 1|your-token-here" \
  -H "Accept: application/json"
```

### Аутентификация через API
```http
POST /api/v1/auth/login
```
**Тело запроса:**
```json
{
  "email": "user@example.com",
  "password": "password"
}
```

**Ответ:**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "User Name",
      "email": "user@example.com"
    },
    "token": "1|your-token-here"
  }
}
```

---

### Health Check
```http
GET /api/v1/health
```
**Описание:** Проверка состояния API (публичный эндпоинт, не требует аутентификации)

**Ответ:**
```json
{
  "status": "ok",
  "timestamp": "2024-01-01T12:00:00.000000Z"
}
```

---

## Аутентификация (Auth)

### Вход в систему
```http
POST /api/v1/auth/login
```

**Тело запроса:**
```json
{
  "email": "user@example.com",
  "password": "password"
}
```

**Ответ (200 OK):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "User Name",
      "email": "user@example.com"
    },
    "token": "1|your-token-here"
  }
}
```

### Регистрация
```http
POST /api/v1/auth/register
```

**Тело запроса:**
```json
{
  "name": "New User",
  "email": "newuser@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

### Выход из системы
```http
POST /api/v1/auth/logout
```
**Требуется:** `Authorization: Bearer {token}`

### Получить информацию о текущем пользователе
```http
GET /api/v1/auth/me
```
**Требуется:** `Authorization: Bearer {token}`

**Ответ:**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "User Name",
      "email": "user@example.com"
    }
  }
}
```

### Обновить токен
```http
POST /api/v1/auth/refresh
```
**Требуется:** `Authorization: Bearer {token}`

---

## Списки покупок (Worksheets)

### Получить список всех списков покупок
```http
GET /api/v1/worksheets?per_page=15&page=1&status=active
```

**Требуется:** `Authorization: Bearer {token}`

**Параметры:**
- `per_page` (optional): Количество на страницу (по умолчанию 15)
- `page` (optional): Номер страницы
- `status` (optional): Фильтр по статусу (`active`, `completed`)

**Ответ:**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Мой список покупок",
        "status": "active",
        "totalSum": "1500.00",
        "isBuy": false,
        "userId": 1,
        "items": [
          {
            "id": 1,
            "name": "Хлеб",
            "quantity": "1.0",
            "price": "50.00",
            "isBuy": false,
            "worksheetId": 1
          }
        ],
        "createdAt": "2024-01-01T12:00:00.000000Z",
        "updatedAt": "2024-01-01T12:00:00.000000Z"
      }
    ],
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 75
  }
}
```

### Получить конкретный список
```http
GET /api/v1/worksheets/{id}
```

**Требуется:** `Authorization: Bearer {token}`

**Ответ:**
```json
{
  "success": true,
  "data": {
    "data": {
      "id": 1,
      "title": "Мой список покупок",
      "status": "active",
      "totalSum": "1500.00",
      "isBuy": false,
      "userId": 1,
      "items": [...]
    }
  }
}
```

### Создать новый список
```http
POST /api/v1/worksheets
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}`

**Тело запроса:**
```json
{
  "title": "Новый список покупок"
}
```

**Ответ (201 Created):**
```json
{
  "success": true,
  "message": "Список покупок успешно создан.",
  "data": {
    "data": {
      "id": 2,
      "title": "Новый список покупок",
      "status": "active",
      "totalSum": "0.00",
      "isBuy": false,
      "userId": 1,
      "items": []
    }
  }
}
```

### Обновить список
```http
PUT /api/v1/worksheets/{id}
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}`

**Тело запроса:**
```json
{
  "title": "Обновленное название"
}
```

### Удалить список
```http
DELETE /api/v1/worksheets/{id}
```

**Требуется:** `Authorization: Bearer {token}`

### Получить все списки пользователя
```http
GET /api/v1/worksheets/user
```

**Требуется:** `Authorization: Bearer {token}`

**Ответ:** Массив всех списков текущего пользователя

### Получить активные списки
```http
GET /api/v1/worksheets/active
```

**Требуется:** `Authorization: Bearer {token}`

**Ответ:**
```json
{
  "success": true,
  "data": {
    "data": [...]
  },
  "count": 5
}
```

### Получить завершенные списки
```http
GET /api/v1/worksheets/completed
```

**Требуется:** `Authorization: Bearer {token}`

### Завершить список
```http
POST /api/v1/worksheets/{id}/complete
```

**Требуется:** `Authorization: Bearer {token}`

### Активировать список
```http
POST /api/v1/worksheets/{id}/activate
```

**Требуется:** `Authorization: Bearer {token}`

### Добавить товар в список
```http
POST /api/v1/worksheets/{id}/items
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}`

**Тело запроса:**
```json
{
  "name": "Молоко",
  "quantity": "2.0",
  "price": "100.00",
  "isBuy": false
}
```

**Ответ:**
```json
{
  "success": true,
  "message": "Товар успешно добавлен.",
  "data": {
    "data": {
      "id": 1,
      "name": "Молоко",
      "quantity": "2.0",
      "price": "100.00",
      "isBuy": false,
      "worksheetId": 1
    }
  }
}
```

### Пересчитать сумму
```http
PATCH /api/v1/worksheets/{id}/recalculate
```

**Требуется:** `Authorization: Bearer {token}`

Пересчитывает сумму на основе купленных товаров.

### Сохранить сумму вручную
```http
PATCH /api/v1/worksheets/{id}/manual-total
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}`

**Тело запроса:**
```json
{
  "totalSum": "1500.00"
}
```

---

## Товары в списках (Worksheet Items)

### Получить все товары
```http
GET /api/v1/worksheet-items?per_page=15&page=1
```

**Требуется:** `Authorization: Bearer {token}`

**Параметры:**
- `per_page` (optional): Количество на страницу
- `page` (optional): Номер страницы

### Получить конкретный товар
```http
GET /api/v1/worksheet-items/{id}
```

**Требуется:** `Authorization: Bearer {token}`

### Создать товар
```http
POST /api/v1/worksheet-items
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}`

**Тело запроса:**
```json
{
  "worksheetId": 1,
  "name": "Хлеб",
  "quantity": "1.0",
  "price": "50.00",
  "isBuy": false
}
```

**Ответ (201 Created):**
```json
{
  "success": true,
  "message": "Товар успешно создан.",
  "data": {
    "data": {
      "id": 1,
      "worksheetId": 1,
      "name": "Хлеб",
      "quantity": "1.0",
      "price": "50.00",
      "isBuy": false
    }
  }
}
```

### Обновить товар
```http
PUT /api/v1/worksheet-items/{id}
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}`

**Тело запроса:**
```json
{
  "name": "Обновленное название",
  "quantity": "2.0",
  "price": "100.00",
  "isBuy": true
}
```

### Удалить товар
```http
DELETE /api/v1/worksheet-items/{id}
```

**Требуется:** `Authorization: Bearer {token}`

### Отметить товар как купленный
```http
POST /api/v1/worksheet-items/{id}/mark-bought
```

**Требуется:** `Authorization: Bearer {token}`

### Отметить товар как некупленный
```http
POST /api/v1/worksheet-items/{id}/mark-not-bought
```

**Требуется:** `Authorization: Bearer {token}`

### Получить товары пользователя
```http
GET /api/v1/worksheet-items/user/{userId}
```

**Требуется:** `Authorization: Bearer {token}`

### Удалить все товары списка
```http
DELETE /api/v1/worksheet-items/by-worksheet/{worksheetId}
```

**Требуется:** `Authorization: Bearer {token}`

---

## Валюты (Currencies)

### Получить все валюты
```http
GET /api/v1/currencies
```

**Требуется:** `Authorization: Bearer {token}`

**Ответ:**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "code": "USD",
        "name": "Доллар США",
        "symbol": "$"
      },
      {
        "id": 2,
        "code": "EUR",
        "name": "Евро",
        "symbol": "€"
      },
      {
        "id": 3,
        "code": "RUB",
        "name": "Российский рубль",
        "symbol": "₽"
      }
    ]
  }
}
```

### Создать валюту
```http
POST /api/v1/currencies
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}`

**Тело запроса:**
```json
{
  "code": "GBP",
  "name": "Британский фунт",
  "symbol": "£"
}
```

### Обновить валюту
```http
PUT /api/v1/currencies/{id}
```

### Удалить валюту
```http
DELETE /api/v1/currencies/{id}
```

---

## Настройки пользователя (User Settings)

### Получить все настройки
```http
GET /api/v1/user-settings
```

**Требуется:** `Authorization: Bearer {token}`

### Получить или создать настройки
```http
GET /api/v1/user-settings/get-or-create
```

**Требуется:** `Authorization: Bearer {token}`

Автоматически создает настройки для пользователя, если их нет.

### Создать настройки
```http
POST /api/v1/user-settings
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}`

**Тело запроса:**
```json
{
  "userId": 1,
  "currencyId": 3
}
```

### Обновить настройки
```http
PUT /api/v1/user-settings/{id}
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}`

**Тело запроса:**
```json
{
  "currencyId": 1
}
```

### Удалить настройки
```http
DELETE /api/v1/user-settings/{id}
```

**Требуется:** `Authorization: Bearer {token}`

---

## Отчеты (Reports)

### Отчет по расходам
```http
GET /api/v1/reports/expense-report?start_date=2024-01-01&end_date=2024-12-31
```

**Требуется:** `Authorization: Bearer {token}`

**Параметры:**
- `start_date` (optional): Начальная дата (формат: YYYY-MM-DD)
- `end_date` (optional): Конечная дата (формат: YYYY-MM-DD)

**Ответ:**
```json
{
  "success": true,
  "data": {
    "totalExpenses": "15000.00",
    "totalPurchases": 25,
    "averageExpense": "600.00",
    "period": {
      "start": "2024-01-01",
      "end": "2024-12-31"
    }
  }
}
```

### Статистика покупок
```http
GET /api/v1/reports/purchase-stats?period=month
```

**Требуется:** `Authorization: Bearer {token}`

**Параметры:**
- `period` (optional): Период (`day`, `week`, `month`, `year`)

**Ответ:**
```json
{
  "success": true,
  "data": {
    "totalPurchases": 150,
    "totalAmount": "75000.00",
    "averagePurchase": "500.00",
    "period": "month"
  }
}
```

### Топ товаров
```http
GET /api/v1/reports/top-products?limit=10&period=month
```

**Требуется:** `Authorization: Bearer {token}`

**Параметры:**
- `limit` (optional): Количество товаров (по умолчанию 10)
- `period` (optional): Период для анализа

**Ответ:**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "name": "Молоко",
        "totalQuantity": "50.0",
        "totalAmount": "5000.00",
        "purchaseCount": 25
      },
      {
        "name": "Хлеб",
        "totalQuantity": "100.0",
        "totalAmount": "3000.00",
        "purchaseCount": 30
      }
    ]
  }
}
```

---

## Посты (Posts)

### Получить список постов
```http
GET /api/v1/posts?per_page=15&page=1
```

**Требуется:** `Authorization: Bearer {token}` + разрешение `read-posts`

**Ответ:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Заголовок поста",
      "content": "Содержимое поста",
      "user": {
        "id": 1,
        "name": "Имя пользователя",
        "email": "user@example.com"
      },
      "media": [...],
      "created_at": "2024-01-01T12:00:00.000000Z",
      "updated_at": "2024-01-01T12:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 75
  }
}
```

### Создать пост
```http
POST /api/v1/posts
Content-Type: application/json
```

**Требуется:** `Authorization: Bearer {token}` + разрешение `create-posts`

**Тело запроса:**
```json
{
  "title": "Новый пост",
  "content": "Содержимое нового поста",
  "media": [1, 2, 3]
}
```

### Обновить пост
```http
PUT /api/v1/posts/{id}
```

**Требуется:** `Authorization: Bearer {token}` + разрешение `edit-posts`

### Удалить пост
```http
DELETE /api/v1/posts/{id}
```

**Требуется:** `Authorization: Bearer {token}` + разрешение `delete-posts`

---

## Коды ответов HTTP

### Успешные ответы
- **200 OK** - Успешный запрос
- **201 Created** - Ресурс успешно создан
- **204 No Content** - Ресурс успешно удален

### Ошибки клиента
- **400 Bad Request** - Неверный запрос
- **401 Unauthorized** - Не авторизован (требуется токен)
- **403 Forbidden** - Доступ запрещен (нет разрешения)
- **404 Not Found** - Ресурс не найден
- **422 Unprocessable Entity** - Ошибки валидации данных
- **429 Too Many Requests** - Превышен лимит запросов

### Ошибки сервера
- **500 Internal Server Error** - Внутренняя ошибка сервера

---

## Обработка ошибок

### 401 Unauthorized
```json
{
  "error": "Unauthorized",
  "message": "Пользователь не аутентифицирован",
  "status_code": 401
}
```

### 403 Forbidden
```json
{
  "error": "Forbidden",
  "message": "У вас нет прав для выполнения действия: read-posts",
  "status_code": 403
}
```

### 422 Unprocessable Entity (Ошибки валидации)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "title": [
      "Поле заголовок обязательно для заполнения"
    ],
    "quantity": [
      "Поле количество должно быть строкой"
    ]
  }
}
```

### 429 Too Many Requests
```json
{
  "message": "Too Many Attempts."
}
```

---

## Система разрешений

### Роли
- **admin** - полный доступ ко всем функциям
- **user** - базовый доступ для работы со своими списками

### Разрешения для API
- **`read-posts`** - чтение постов
- **`create-posts`** - создание постов
- **`edit-posts`** - редактирование постов
- **`delete-posts`** - удаление постов

### Проверка разрешений
API автоматически проверяет разрешения пользователя перед выполнением операций. Если у пользователя нет необходимого разрешения, возвращается ошибка **403 Forbidden**.

---

## Rate Limiting

API имеет ограничения на количество запросов для защиты от злоупотреблений:

### Аутентифицированные пользователи
- **60 запросов в минуту** для всех эндпоинтов
- **1000 запросов в час** для создания/обновления ресурсов

### Неаутентифицированные запросы
- **10 запросов в минуту** для публичных эндпоинтов (только `/health`)

### Заголовки ответа
```http
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1640995200
```

---

## Важные особенности API

### Flutter совместимость
API специально настроен для работы с Flutter приложениями:

1. **camelCase** - все поля в ответах используют camelCase (`totalSum`, `isBuy`, `worksheetId`)
2. **data.data структура** - ответы обернуты в `data.data` для удобства работы в Flutter
3. **Строковый формат для quantity** - количество всегда строка с одним знаком после запятой (`"3.0"`)
4. **Цена уже итоговая** - поле `price` в товаре уже представляет итоговую сумму (не нужно умножать на количество)

### Пример правильного ответа
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Список",
        "totalSum": "1500.00",
        "isBuy": false
      }
    ]
  }
}
```

### Формат данных

**Количество (quantity):**
- Всегда строка
- Всегда один знак после запятой: `"3.0"`, `"1.5"`, `"10.0"`
- По умолчанию: `"1.0"` если не указано

**Цена (price):**
- Строка с двумя знаками после запятой: `"150.50"`, `"1000.00"`
- Представляет итоговую сумму для товара (уже учтено количество)

**Сумма списка (totalSum):**
- Строка с двумя знаками после запятой
- Автоматически пересчитывается при изменении товаров
- Можно задать вручную через `/manual-total`

---

## Примеры использования

### Создание списка покупок с товарами
```bash
# 1. Создаем список
curl -X POST http://localhost:8000/api/v1/worksheets \
  -H "Authorization: Bearer 1|your-token" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Продукты на неделю"
  }'

# 2. Добавляем товары
curl -X POST http://localhost:8000/api/v1/worksheets/1/items \
  -H "Authorization: Bearer 1|your-token" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Молоко",
    "quantity": "2.0",
    "price": "200.00",
    "isBuy": false
  }'
```

### Получение активных списков
```bash
curl -X GET http://localhost:8000/api/v1/worksheets/active \
  -H "Authorization: Bearer 1|your-token" \
  -H "Accept: application/json"
```

### Отметить товар как купленный
```bash
curl -X POST http://localhost:8000/api/v1/worksheet-items/1/mark-bought \
  -H "Authorization: Bearer 1|your-token"
```

### Получить отчет по расходам
```bash
curl -X GET "http://localhost:8000/api/v1/reports/expense-report?start_date=2024-01-01&end_date=2024-12-31" \
  -H "Authorization: Bearer 1|your-token" \
  -H "Accept: application/json"
```

---

## Настройка и конфигурация

### Переменные окружения
```env
# API настройки
SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1
SANCTUM_EXPIRATION=43200  # 30 дней в минутах

# Rate limiting
THROTTLE_API=60,1  # 60 запросов в минуту
```

### CORS настройки
API настроен для работы с:
- `localhost:3000` (React/Vue приложения)
- `127.0.0.1:8000` (локальная разработка)
- Flutter приложения (любые домены в продакшне)

---

**Версия документации:** 1.0.0  
**Последнее обновление:** 2025-11-02  
**API версия:** v1

