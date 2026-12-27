# php-prime-numbers

A small PHP exercise from my web security coursework. It prints the numbers 1 to 100 and highlights the prime numbers.

Requires PHP 8.2+ and Composer. From the repository root:
```sh
php -r "file_exists('.env') || copy('.env.example', '.env');" && composer install && php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');" && php artisan migrate
php artisan serve
```
Open `http://127.0.0.1:8000/php1`.
