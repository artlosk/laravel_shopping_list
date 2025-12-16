# Руководство по запуску ShoppingList Backend

Пошаговое руководство по установке и запуску проекта.

## Пошаговая установка

### Шаг 1: Клонирование проекта
```bash
git clone <repository-url>
cd shoppinglist_backend
```

### Шаг 2: Настройка окружения
```bash
# Копируем файл с настройками
cp .env.example .env

# Редактируем настройки (если нужно)
nano .env
```

### Шаг 3: Установка PHP зависимостей
```bash
# Если composer уже установлен локально
composer install

# Или через Sail (внутри Docker)
./vendor/bin/sail composer install
```

### Шаг 4: Установка Node.js зависимостей
```bash
# Локально (если Node.js установлен)
npm install

# Или через Sail
./vendor/bin/sail npm install
```

## Запуск через Docker (Laravel Sail)

### Первый запуск
```bash
# Поднимаем все контейнеры (в фоне)
./vendor/bin/sail up -d

# Проверяем статус
./vendor/bin/sail ps

# Должны увидеть контейнеры: laravel.test, mysql (или sqlite), redis (если настроен)
```

### Настройка приложения
```bash
# Генерируем ключ приложения
./vendor/bin/sail artisan key:generate

# Создаем символическую ссылку для storage
./vendor/bin/sail artisan storage:link

# Запускаем миграции и сидеры
./vendor/bin/sail artisan migrate --seed

# Очищаем и кешируем конфигурацию
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan config:cache
```

### Сборка фронтенда
```bash
# Для разработки (с hot reload)
./vendor/bin/sail npm run dev

# Или для продакшна (одноразовая сборка)
./vendor/bin/sail npm run build
```

### Запуск сервера разработки
```bash
# Если используем npm run dev - сервер уже запущен
# Для запуска Laravel сервера отдельно (если нужно)
./vendor/bin/sail artisan serve --host=0.0.0.0 --port=8000
```

## Настройка прав доступа к файлам

### Важно для Linux/Mac
```bash
# Права на папки (755)
find . -type d -exec chmod 755 {} \;

# Права на файлы (644)
find . -type f -exec chmod 644 {} \;

# Права на исполняемые файлы
chmod +x artisan
chmod +x vendor/bin/sail

# Права на папки для записи (важно!)
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
chmod -R 775 public/storage/

# Если используете www-data (Linux продакшн)
sudo chown -R www-data:www-data storage/
sudo chown -R www-data:www-data bootstrap/cache/
```

### Проверка прав
```bash
# Проверяем критические папки
ls -la storage/
ls -la bootstrap/cache/
ls -la public/storage/

# Должны видеть права 775 или 777 для папок
```

## Доступ к приложению

После успешного запуска доступны:

- **Frontend**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin
- **API**: http://localhost:8000/api/v1
- **Health Check**: http://localhost:8000/api/v1/health

## Работа с базой данных

### Миграции
```bash
# Создание новой миграции
./vendor/bin/sail artisan make:migration create_table_name

# Запуск миграций
./vendor/bin/sail artisan migrate

# Откат последней миграции
./vendor/bin/sail artisan migrate:rollback

# Откат всех миграций
./vendor/bin/sail artisan migrate:reset

# Пересоздание базы данных (ОСТОРОЖНО - удаляет все данные!)
./vendor/bin/sail artisan migrate:fresh

# Пересоздание с сидерами
./vendor/bin/sail artisan migrate:fresh --seed
```

### Сидеры
```bash
# Запуск всех сидеров
./vendor/bin/sail artisan db:seed

# Запуск конкретного сидера
./vendor/bin/sail artisan db:seed --class=AdminUserSeeder

# Миграции + сидеры одной командой
./vendor/bin/sail artisan migrate --seed
```

### Tinker - интерактивная консоль
```bash
# Запуск Tinker
./vendor/bin/sail artisan tinker

# Примеры использования:
# Создание пользователя
$user = App\Models\User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => Hash::make('password')
]);

# Получение всех пользователей
$users = App\Models\User::all();

# Создание списка покупок
$worksheet = App\Models\Worksheet::create([
    'title' => 'Мой список',
    'user_id' => 1,
    'status' => 'active'
]);

# Работа с ролями
$user = App\Models\User::find(1);
$user->assignRole('admin');
$user->givePermissionTo('create-posts');

# Выход
exit
```

## Команды для разработки

### Очистка кеша
```bash
# Очистка всех кешей одной командой
./vendor/bin/sail artisan optimize:clear

# Или по отдельности:
./vendor/bin/sail artisan cache:clear
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan route:clear
./vendor/bin/sail artisan view:clear
./vendor/bin/sail artisan event:clear
```

### Оптимизация
```bash
# Кеширование конфигурации (для продакшна)
./vendor/bin/sail artisan config:cache

# Кеширование маршрутов
./vendor/bin/sail artisan route:cache

# Кеширование представлений
./vendor/bin/sail artisan view:cache

# Оптимизация автозагрузки
./vendor/bin/sail composer dump-autoload --optimize
```

### Отладка
```bash
# Просмотр логов в реальном времени
tail -f storage/logs/laravel.log

# Просмотр конфигурации
./vendor/bin/sail artisan config:show

# Просмотр всех маршрутов
./vendor/bin/sail artisan route:list

# Просмотр маршрутов API
./vendor/bin/sail artisan route:list --path=api
```

### Управление контейнерами
```bash
# Остановка контейнеров
./vendor/bin/sail down

# Перезапуск контейнеров
./vendor/bin/sail restart

# Просмотр логов контейнеров
./vendor/bin/sail logs

# Выполнение команд в контейнере
./vendor/bin/sail shell

# Просмотр статуса
./vendor/bin/sail ps
```

## Продакшн настройки

### Подготовка к деплою
```bash
# Установка без dev пакетов
./vendor/bin/sail composer install --optimize-autoloader --no-dev

# Сборка фронтенда для продакшна
./vendor/bin/sail npm run build

# Оптимизация Laravel
./vendor/bin/sail artisan config:cache
./vendor/bin/sail artisan route:cache
./vendor/bin/sail artisan view:cache
./vendor/bin/sail artisan event:cache
```

### Настройка Nginx (пример)
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/shoppinglist_backend/public;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    
    index index.php;
    charset utf-8;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }
    
    error_page 404 /index.php;
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Настройка PHP-FPM
Основные настройки в `/etc/php/8.2/fpm/pool.d/www.conf`:
- `user = www-data`
- `group = www-data`
- `listen = /var/run/php/php8.2-fpm.sock`

### Настройка cron
```bash
# Добавление в crontab
sudo crontab -e

# Добавление задачи для Laravel Scheduler
* * * * * cd /path/to/shoppinglist_backend && php artisan schedule:run >> /dev/null 2>&1
```

## Тестовые пользователи

После запуска сидеров доступны:

### Администратор
- **Email**: `admin@example.com`
- **Пароль**: `admin123`
- **Роль**: `admin`
- **Разрешения**: все

### Обычный пользователь
- **Email**: `test@example.com`
- **Пароль**: `password`
- **Роль**: `user`
- **Разрешения**: чтение постов, управление своими списками

## Дебаг

### Права доступа
```bash
# Исправление прав для Linux/Mac
sudo chown -R $USER:$USER storage/
sudo chown -R $USER:$USER bootstrap/cache/
sudo chmod -R 775 storage/
sudo chmod -R 775 bootstrap/cache/
```

### БД
```bash
# Пересоздание базы данных
./vendor/bin/sail artisan migrate:fresh --seed

# Проверка подключения
./vendor/bin/sail artisan tinker
>>> DB::connection()->getPdo();
```

### Кеш
```bash
# Полная очистка кеша
./vendor/bin/sail artisan optimize:clear
./vendor/bin/sail composer dump-autoload
rm -rf bootstrap/cache/*.php
```

### Контейнера
```bash
# Пересборка контейнеров
./vendor/bin/sail build --no-cache

# Очистка Docker
docker system prune -a

# Полная переустановка
./vendor/bin/sail down -v
./vendor/bin/sail up -d
```

### Зависимости
```bash
# Переустановка PHP пакетов
./vendor/bin/sail composer install --no-cache

# Переустановка Node.js пакетов
rm -rf node_modules package-lock.json
./vendor/bin/sail npm install
```

### Хранилище
```bash
# Пересоздание символической ссылки
./vendor/bin/sail artisan storage:link

# Очистка временных файлов
./vendor/bin/sail artisan storage:clear

# Очистка загруженных файлов (ОСТОРОЖНО!)
rm -rf storage/app/public/*
```

1. Логи: `./vendor/bin/sail logs` или `tail -f storage/logs/laravel.log`
2. Права доступа к файлам (см. раздел выше)
3. Конфигурация: `./vendor/bin/sail artisan config:show`
4Маршруты: `./vendor/bin/sail artisan route:list`

---
