# 🛒 ShoppingList Backend

Laravel-приложение для управления списками покупок с полнофункциональной админ-панелью и RESTful API. Интеграция с Flutter приложением.

## Возможности

### Система списков покупок
- **Управление списками** - создание, редактирование, удаление списков покупок
- **Товары в списках** - добавление товаров с количеством и ценой
- **Статусы товаров** - отслеживание купленных/некупленных позиций
- **Автоматический расчет** - подсчет общей суммы на основе купленных товаров
- **Ручной ввод суммы** - возможность указать итоговую сумму вручную
- **Валюты** - поддержка разных валют для пользователей
- **Настройки пользователя** - персонализация через пользовательские настройки

### Безопасность и авторизация
- **Laravel Sanctum** - API аутентификация
- **Spatie Laravel Permission** - система ролей и разрешений
- **Управление токенами** - создание и отзыв API токенов с истечением срока
- **Двухфакторная аутентификация** через API токены

### Управление пользователями
- **Роли**: admin, user с детальными разрешениями
- **Профили пользователей** с управлением API токенами
- **Настройки пользователя** - валюта и другие параметры
- **Безопасная смена паролей** с валидацией

### CRUD для разделов
- **CRUD операции** для разделов
- **Медиафайлы** через Spatie MediaLibrary
- **Пагинация и фильтрация** для удобной навигации

### Отчеты и аналитика
- **Отчет по расходам** - детальная статистика трат
- **Статистика покупок** - анализ активности пользователя
- **Топ товаров** - самые популярные покупки

### Интерфейс
- **AdminLTE 4** - админ-панель
- **Bootstrap 5** - CSS
- **Темная тема** с автоматическим переключением
- **Адаптивный дизайн** для всех устройств
- **FontAwesome иконки**

### RESTful API
- **Версионирование API** (v1)
- **Пагинация**
- **Валидация данных**
- **Обработка ошибок**
- **Rate limiting**

## Архитектура проекта

### Стек
- **Backend**: Laravel 11 с PHP 8.2+
- **Frontend**: Blade + Bootstrap 5 + Vite
- **Database**: SQLite (разработка) / MySQL/PostgreSQL (продакшн)
- **Containerization**: Docker + Laravel Sail
- **Authentication**: Laravel Sanctum
- **Permissions**: Spatie Laravel Permission
- **Media**: Spatie MediaLibrary
- **Admin Panel**: AdminLTE 4

### Архитектурные паттерны
- **Service Layer** - вся бизнес-логика в сервисах
- **Repository Pattern** - абстракция доступа к данным
- **Form Request Validation** - валидация в отдельных классах
- **Resource Transformers** - преобразование данных для API
- **Policy Classes** - централизованная авторизация

### Структура проекта
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/              # API контроллеры (RESTful)
│   │   ├── Backend/          # Админ-панель контроллеры
│   │   └── Frontend/         # Публичная часть
│   ├── Middleware/           # Кастомные middleware
│   ├── Requests/             # Form Request валидация
│   │   ├── Api/              # API запросы (camelCase)
│   │   ├── Backend/          # Админка запросы
│   │   └── Common/           # Общие запросы
│   └── Resources/            # API Resource трансформеры
├── Models/                   # Eloquent модели
├── Services/                 # Бизнес-логика
│   ├── Api/                  # API сервисы
│   └── Backend/              # Админка сервисы
├── Repositories/             # Репозитории (DAO)
│   └── Api/                  # API репозитории
└── Policies/                 # Политики авторизации

database/
├── migrations/               # Миграции БД
├── seeders/                  # Сидеры для тестовых данных
└── factories/                # Фабрики для генерации данных

resources/
├── views/
│   ├── backend/              # Шаблоны админки (унифицированные)
│   ├── frontend/             # Публичные шаблоны
│   └── layouts/              # Базовые макеты
├── css/backend/              # Стили для админки
│   ├── base.css              # Базовые стили
│   ├── components.css        # Компоненты (таблицы, формы)
│   └── dark-mode.css         # Темная тема
└── js/backend/               # JavaScript для админки

routes/
├── api.php                   # API маршруты (версионированные)
└── web.php                   # Web маршруты (админка + публичка)

lang/                         # Языковые файлы (Laravel 9+)
├── en/                       # Английский
├── ru/                       # Русский
└── vendor/                   # Переводы пакетов
```

### Установка
```bash
# 1. Клонирование репозитория
git clone <repository-url>
cd shoppinglist_backend

# 2. Настройка окружения
cp .env.example .env

# 3. Запуск контейнеров
./vendor/bin/sail up -d

# 4. Установка зависимостей
./vendor/bin/sail composer install
./vendor/bin/sail npm install

# 5. Настройка приложения
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan storage:link
./vendor/bin/sail artisan migrate --seed

# 6. Сборка фронтенда
./vendor/bin/sail npm run build
```

### Доступ к приложению
- **Frontend**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin
- **API**: http://localhost:8000/api/v1

### Тестовые пользователи
После выполнения сидеров доступны:

**Администратор**
- Email: `admin@example.com`
- Пароль: `admin123`
- Роль: `admin` (полный доступ)

**Обычный пользователь**
- Email: `test@example.com`
- Пароль: `password`
- Роль: `user` (ограниченный доступ)

## API Endpoints

### Аутентификация
```http
POST /api/v1/auth/login
POST /api/v1/auth/register
POST /api/v1/auth/logout
GET  /api/v1/auth/me
POST /api/v1/auth/refresh
```

### Списки покупок (Worksheets)
```http
GET    /api/v1/worksheets
POST   /api/v1/worksheets
GET    /api/v1/worksheets/{id}
PUT    /api/v1/worksheets/{id}
DELETE /api/v1/worksheets/{id}
GET    /api/v1/worksheets/user
GET    /api/v1/worksheets/active
GET    /api/v1/worksheets/completed
POST   /api/v1/worksheets/{id}/complete
POST   /api/v1/worksheets/{id}/activate
POST   /api/v1/worksheets/{id}/items
PATCH  /api/v1/worksheets/{id}/recalculate
PATCH  /api/v1/worksheets/{id}/manual-total
```

### Товары (Worksheet Items)
```http
GET    /api/v1/worksheet-items
POST   /api/v1/worksheet-items
GET    /api/v1/worksheet-items/{id}
PUT    /api/v1/worksheet-items/{id}
DELETE /api/v1/worksheet-items/{id}
POST   /api/v1/worksheet-items/{id}/mark-bought
POST   /api/v1/worksheet-items/{id}/mark-not-bought
```

### Валюты
```http
GET    /api/v1/currencies
POST   /api/v1/currencies
GET    /api/v1/currencies/{id}
PUT    /api/v1/currencies/{id}
DELETE /api/v1/currencies/{id}
```

### Настройки пользователя
```http
GET    /api/v1/user-settings
POST   /api/v1/user-settings
GET    /api/v1/user-settings/get-or-create
GET    /api/v1/user-settings/{id}
PUT    /api/v1/user-settings/{id}
DELETE /api/v1/user-settings/{id}
```

### Отчеты
```http
GET /api/v1/reports/expense-report
GET /api/v1/reports/purchase-stats
GET /api/v1/reports/top-products
```

### Посты
```http
GET    /api/v1/posts
POST   /api/v1/posts
GET    /api/v1/posts/{id}
PUT    /api/v1/posts/{id}
DELETE /api/v1/posts/{id}
```

> Подробная документация API находится в [documentation/API_DOCUMENTATION.md](documentation/API_DOCUMENTATION.md)

## Система разрешений

### Роли
- **admin** - полный доступ ко всем функциям системы
- **user** - базовый доступ для работы со своими списками

### Разрешения
- **access-admin-panel** - доступ к админ-панели
- **manage-users** - управление пользователями
- **read-posts** - чтение постов
- **create-posts** - создание постов
- **edit-posts** - редактирование постов
- **delete-posts** - удаление постов
- **manage-roles** - управление ролями
- **manage-permissions** - управление разрешениями

## Разработка

### Команды
```bash
# Разработка с hot reload
./vendor/bin/sail npm run dev

# Очистка всех кешей
./vendor/bin/sail artisan optimize:clear

# Запуск тестов
./vendor/bin/sail artisan test

# Интерактивная консоль
./vendor/bin/sail artisan tinker

# Просмотр маршрутов
./vendor/bin/sail artisan route:list

# Просмотр логов
tail -f storage/logs/laravel.log
```

### Стандарты
- **PSR-12** для PHP кода
- **SOLID принципы** в архитектуре
- **Service Layer** для бизнес-логики
- **Repository Pattern** для доступа к данным
- **Form Request Validation** для валидации
- **Resource Classes** для трансформации API ответов

## Зависимости

### Основные пакеты
- **Laravel 11** - основной фреймворк
- **Laravel Sanctum** - API аутентификация
- **Spatie Laravel Permission** - роли и разрешения
- **Spatie MediaLibrary** - управление медиафайлами
- **AdminLTE 4** - админ-панель
- **Bootstrap 5** - CSS фреймворк

### Dev зависимости
- **Laravel Sail** - Docker окружение
- **Vite** - сборщик фронтенда
- **PHPUnit** - тестирование

## Документация

Вся подробная документация находится в папке `documentation/`:

- [API_DOCUMENTATION.md](documentation/API_DOCUMENTATION.md) - полная документация API
- [START.md](documentation/START.md) - подробное руководство по запуску

## Деплой

### Продакшн настройки
```bash
# Оптимизация для продакшна
./vendor/bin/sail artisan config:cache
./vendor/bin/sail artisan route:cache
./vendor/bin/sail artisan view:cache
./vendor/bin/sail composer install --optimize-autoloader --no-dev
./vendor/bin/sail npm run build
```

### Требования сервера
- **PHP 8.2+** с расширениями
- **MySQL 8.0+** или **PostgreSQL 13+**
- **Nginx** или **Apache** с mod_rewrite
- **SSL сертификат** (обязательно для продакшна)
- **Composer** для установки зависимостей
- **Node.js 18+** для сборки фронтенда

## Лицензия

Этот проект лицензирован под **MIT [LICENSE](LICENSE)**.
