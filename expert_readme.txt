EcoCity • инструкция по запуску

PHP 8.2–8.4, Composer 2, MySQL 8.0, Git 2.30+, расширения pdo_mysql, mbstring,
openssl, fileinfo, xml, curl, GD с WebP. Для Git-хуков нужен Bash и PHP в PATH.
В проекте нет обязательной сборки Node.js.

1. В корне репозитория выполните git config core.hooksPath .githooks
2. Создайте две отдельные пустые базы MySQL с utf8mb4_unicode_ci.
   CREATE DATABASE ecocity CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE ecocity_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
3. Перейдите в каталог приложения командой cd ecocity
   composer install
   Скопируйте .env.example в .env и укажите DB_HOST, DB_PORT, DB_USERNAME,
   DB_PASSWORD, APP_URL. В локальном OSPanel MySQL 8.0 доступен на 127.0.1.30.
   У учётной записи должны быть права на обе базы. Не публикуйте .env.
4. Выполните в каталоге ecocity
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve --port=8173
   Откройте http://127.0.0.1:8173
   Для OSPanel в .osp/project.ini указан web_root {base_dir}\ecocity\public.
   После перечитывания конфигурации панели домен проекта — http://ecocity/
5. Для фоновой обработки запустите в двух отдельных терминалах из каталога ecocity
   php artisan schedule:work
   php artisan queue:work --tries=3
   Разовый запуск закрытия — php artisan events:close-registrations
   MAIL_MAILER=log, QUEUE_CONNECTION=database. Письма доступны в storage/logs/laravel.log.
6. php artisan test
   phpunit.xml принудительно выбирает ecocity_test. Тесты пересоздают тестовые таблицы.
   Не храните в тестовой базе рабочие данные. Отключите кэш настроек при смене окружения.
   На отдельной копии после миграций можно выполнить php artisan db:seed --class=LoadTestSeeder
   Для полного сброса только демонстрационной базы — php artisan migrate:fresh --seed
   Эта команда удаляет все её таблицы. Дамп db/ecocity.sql является альтернативой
   миграциям и сидеру. В дампе даты фиксированы, а сидер рассчитывает их заново.

Демонстрационные учётные записи
admin@ecocity.wsk / adminpass
admin2@ecocity.wsk / adminpass2
user01@ecocity.wsk … user30@ecocity.wsk / userpass1
Капитаны — user01, user06, user13, user21, user24, user26.
user27, user28 и user29 без команды. user30 заблокирован.
Приглашение /invite/TESTINVITE0000000000000000000000000000001

Ограничения
Это учебные данные. Перед внешним размещением смените пароли, настройте SMTP и HTTPS.
Пример контактов в подвале вымышлен. Драйвер log сохраняет содержимое писем локально.
Разработка выполнена за один день с помощью Codex. Срок в семь дней и пять дней
активности не выполнен. Защита веток на GitHub не настроена. Проверки браузера
проводились в Chrome. Полный аудит WCAG и проверка в Firefox Developer Edition не проводились.
