# inisialisasi program
composer install

## copy env
copy .env.example .env

## generate app key
php artisan key:generate

## connect storage
php artisan storage:link

# inisialisasi database
## menjalankan migration
php artisan migrate

## reset database
php artisan migrate:fresh

## isi data dummy
php artisan db:seed --class=EmployeeSeeder
