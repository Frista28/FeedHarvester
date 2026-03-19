## Как развернуть проект

### 1. Подготовить окружение

Скопируйте пример конфигурации в `src`:

```powershell
Copy-Item src\.env.example src\.env
```

Для запуска в Docker обновите `src/.env`, чтобы приложение использовало контейнеры MySQL и Redis:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret

QUEUE_CONNECTION=redis
REDIS_HOST=redis
REDIS_PORT=6379

APP_URL=http://localhost
```

### 2. Поднять контейнеры

Запустите Docker Compose из корня проекта:

```powershell
docker compose up -d --build
```

После запуска будут доступны:

- приложение: `http://localhost`
- Selenoid UI: `http://localhost:8080`
- phpMyAdmin: `http://localhost:8081`
- MySQL: `localhost:3306`
- Redis: `localhost:6379`

### 3. Установить PHP-зависимости

```powershell
docker compose exec app composer install
```

### 4. Сгенерировать ключ приложения

```powershell
docker compose exec app php artisan key:generate
```

## Как запустить миграции и сидеры

Запуск миграций вместе с сидерами:

```powershell
docker compose exec app php artisan migrate --seed
```

`DatabaseSeeder` создаёт:

- роли
- системного администратора
- настройки парсера
- тестовые статьи и просмотры статей в окружении `local`

## Как запустить тесты

Запуск тестов внутри контейнера `app`:

```powershell
docker compose exec app php artisan test
```

## Как запустить парсинг вручную

Парсинг запускается Artisan-командой:

```powershell
docker compose exec app php artisan parsing:run
```

Принудительный запуск с игнорированием настройки `parser_enabled`:

```powershell
docker compose exec app php artisan parsing:run --force
```

Важно:

- `parsing:run` только ставит задачу в очередь
- для фактической обработки должны работать `redis`, `queue-worker` и `selenoid`
- планировщик проекта также запускает парсинг каждый час
- Horizon доступен внутри приложения по адресу `/horizon`

## Описание переменных окружения

Основные переменные, которые используются в проекте:

### Приложение

- `APP_NAME` - имя приложения
- `APP_ENV` - имя окружения, обычно `local`
- `APP_KEY` - ключ шифрования Laravel
- `APP_DEBUG` - режим отладки
- `APP_URL` - базовый URL приложения

### База данных

- `DB_CONNECTION` - драйвер базы данных, для Docker используется `mysql`
- `DB_HOST` - хост MySQL, для Docker используется `db`
- `DB_PORT` - порт MySQL, по умолчанию `3306`
- `DB_DATABASE` - имя базы данных
- `DB_USERNAME` - пользователь базы данных
- `DB_PASSWORD` - пароль базы данных

### Очереди, кэш, сессии

- `QUEUE_CONNECTION` - драйвер очереди, в проекте используется `redis`
- `CACHE_STORE` - драйвер кэша
- `SESSION_DRIVER` - драйвер сессий

### Redis

- `REDIS_CLIENT` - клиент Redis, по умолчанию `phpredis`
- `REDIS_HOST` - хост Redis, для Docker используется `redis`
- `REDIS_PASSWORD` - пароль Redis
- `REDIS_PORT` - порт Redis, по умолчанию `6379`

### Файлы и почта

- `FILESYSTEM_DISK` - файловый диск по умолчанию
- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` - настройки почты
