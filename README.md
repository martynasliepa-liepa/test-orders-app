1. Susikurkite tuscia aplankala ir atsidarykite ji per visual code
terminale iveskite sia komanda:

git clone https://github.com/martynasliepa-liepa/test-orders-app.git .

2 Terminale iveskite sia komanda:

composer install

3. Sukuriam env faila terminale komanda:

cp .env.example .env

tada ieikite i env faila ir pakeistike db eilutes
pvz (naudota MySQL su xamp ir sukurta db pavadinimu test)

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=test
DB_USERNAME=root
DB_PASSWORD=

4. Rakto sugeneravimas su komanda terminale:

php artisan key:generate

5. Paleidziama migracija ir uzpildome duomenimis su komanda termianle:

php artisan migrate:fresh --seed

6. Su komanda startuoajme serveri

php artisan serve

ir nasykleje nueikite i -> http://127.0.0.1:8000/admin/orders
