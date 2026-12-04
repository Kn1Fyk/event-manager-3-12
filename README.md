# EventManager

Навчальний WEB-застосунок для публікації заходів (конференції, тренінги, змагання) і реєстрації учасників.
Адміністратор створює, публікує й архівує заходи, переглядає заявки, користувачів і статистику.
Зареєстрований користувач подає та скасовує заявки з урахуванням кількості вільних місць і бачить їх
в особистому кабінеті. Гість переглядає каталог, шукає й фільтрує заходи.

## Технології

- Laravel 12 (MVC, Eloquent ORM, Blade, Form Request, Gate, middleware)
- PHP 8.2+ (перевірено на 8.3), Composer 2
- MariaDB 10.11 / MySQL 8 (InnoDB, utf8mb4)
- Tailwind CSS 4 + Vite 7, JavaScript (підтвердження видалення, мобільне меню)
- PHPUnit 11 (Feature-тести з RefreshDatabase)

## Вимоги до середовища

PHP 8.2+ з розширеннями `pdo_mysql`, `mbstring`, `fileinfo`, `gd` (для тесту зображень), Composer 2,
Node.js 22.12+ і npm, сервер MariaDB/MySQL. У `php.ini` значення `upload_max_filesize` і `post_max_size`
мають перевищувати 2 МБ, щоб обмеження розміру зображення перевіряв сам Laravel.

## Встановлення

Перед запуском створіть окрему порожню базу даних і впишіть фактичні параметри підключення в `.env`.

```sql
CREATE DATABASE event_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

PowerShell:

```powershell
git clone <URL-власного-репозиторію> event-manager
cd event-manager
composer install
Copy-Item .env.example .env
# У .env налаштувати DB_*, APP_URL, SESSION_DRIVER=file, CACHE_STORE=file
php artisan key:generate
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Для Bash команда копіювання: `cp .env.example .env`. Застосунок відкривається за адресою з `APP_URL`
(за замовчуванням http://127.0.0.1:8000). Для розробки замість `npm run build` можна запустити `npm run dev`
в окремому терміналі.

## Демонстраційні записи

Сідер `DatabaseSeeder` створює 3 користувачі, 3 категорії, 15 заходів (12 опублікованих, 2 чернетки,
1 архівний) і 12 заявок (10 активних, 2 скасовані). Перший захід має місткість 2 і повністю заповнений.

| Роль | Email | Пароль |
|---|---|---|
| Адміністратор | admin@example.test | DemoPass123! |
| Користувач | user1@example.test | DemoPass123! |
| Користувач | user2@example.test | DemoPass123! |

Паролі призначені лише для локального навчання. Не запускайте сідер у робочій БД: він оновлює демонстраційні
записи. Зображення заходів завантажуються через адмінпанель (форма редагування, поле «Зображення»); без
зображення показується заглушка `public/images/placeholder.png`.

## Тестування

1. Створіть окрему БД `event_manager_test` з доступом для локального користувача.
2. Скопіюйте `.env` до `.env.testing`, змініть `APP_ENV=testing` і `DB_DATABASE=event_manager_test`
   (файл `.env.testing` не додається до Git).
3. Перевірте, що тести не працюватимуть з основною БД:
   `php artisan tinker --env=testing` → `DB::connection()->getDatabaseName()` має повернути `event_manager_test`.
4. Запустіть:

```bash
php artisan config:clear
npm run build
php artisan test
```

Набір містить 40 тестів: `CourseWorkflowTest`, `RegistrationTest`, `AdminCrudTest`, `ValidationTest`,
`ImageUploadTest`, `ProfileTest`, `CatalogTest`, `StatisticsTest`. Паралельне подання заявок
перевіряється окремо на сервері з кількома робочими процесами (Herd або
`PHP_CLI_SERVER_WORKERS=4 php artisan serve --no-reload`), оскільки послідовний тест цього не доводить.

## Структура

| Каталог / файл | Призначення |
|---|---|
| `app/Models/` | User, Category, Item, Application |
| `app/Http/Controllers/` | Home, Item, Auth, Application, Profile |
| `app/Http/Controllers/Admin/` | ItemController (CRUD), StatisticsController |
| `app/Http/Requests/` | StoreItemRequest, UpdateItemRequest |
| `app/Providers/AppServiceProvider.php` | Gate `admin` |
| `database/migrations/` | структура БД, зовнішні ключі, індекси |
| `database/seeders/DatabaseSeeder.php` | демонстраційні дані |
| `resources/views/` | layouts, home, items, auth, profile, admin, errors |
| `resources/css/app.css`, `resources/js/app.js` | Tailwind, JavaScript |
| `routes/web.php` | маршрути |
| `lang/uk/` | українські повідомлення валідації та пагінації |
| `tests/Feature/` | автоматизовані тести |

## Production

Задайте `APP_ENV=production`, `APP_DEBUG=false`, фактичний `APP_URL`, HTTPS, надійні облікові дані БД,
корінь WEB-сервера — каталог `public/`. Не запускайте демонстраційний сідер у production і створіть власний
обліковий запис адміністратора з надійним паролем.
