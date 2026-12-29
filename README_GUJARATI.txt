EMPLOYEE_MANAGEMENT - LARAVEL PROJECT (Laravel 10)
====================================================

IMPORTANT
---------
Aa ZIP ma Laravel project, Login, Register, Home page ane protected Dashboard chhe.
Local machine par PHP/Laragon/MySQL configuration alag hoi shake chhe, etle koi pan ZIP
100% error-free run thavani guarantee api shakati nathi. Aa package ma setup steps ane
local checks aapela chhe.

1) OLD PROJECT NO BACKUP
------------------------
- Laragon bandh karo / chalti php artisan serve window ma Ctrl+C dabavo.
- C:\laragon\www\employee_management folder ne employee_management_backup naam aapo.
- Aa ZIP extract kari folder nu naam employee_management rakho.
- Final path aa hovo joiye:
  C:\laragon\www\employee_management\artisan
  C:\laragon\www\employee_management\vendor\autoload.php

2) LARAGON / PHP CHECK
----------------------
- Laragon ma Apache ane MySQL start karo.
- Laragon Terminal kholo (regular Windows CMD karta Laragon Terminal vadhu saru).
- PHP 8.1 ke tena karta navu version vapro.
- PHP extensions enabled hovi joiye: openssl, pdo_mysql, mbstring, tokenizer,
  xml, ctype, fileinfo, curl, dom.
- PHP extension enable karva: Laragon > Menu > PHP > Extensions ma jaruri extensions
  tick karo, pachhi Laragon restart karo.

3) DATABASE BANAO
-----------------
- Browser ma http://localhost/phpmyadmin kholo.
- Databases tab ma employee_management naam nu database banao.
- Collation utf8mb4_unicode_ci rakhsho to saru.

4) PROJECT SETUP
----------------
- Laragon Terminal ma aa commands ek-ek kari chalaavo:

  cd C:\laragon\www\employee_management
  copy .env.example .env
  php artisan key:generate
  php artisan optimize:clear
  php artisan migrate
  php artisan serve

- Jo .env already hoy to copy command par overwrite na karsho. .env ma aa settings
  check karo:

  APP_ENV=local
  APP_DEBUG=true
  APP_URL=http://127.0.0.1:8000
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=employee_management
  DB_USERNAME=root
  DB_PASSWORD=
  SESSION_DRIVER=file
  CACHE_DRIVER=file

  Tamara MySQL ma root password hoy to DB_PASSWORD ma tamaro local password nakho.

- Jo vendor folder missing hoy to migrate karta pela composer install chalaavo.
- Jo migrate kahe 'Nothing to migrate', to e error nathi; migrations already run thai gai chhe.

5) BROWSER MA TEST
------------------
- Home:     http://127.0.0.1:8000
- Login:    http://127.0.0.1:8000/login
- Register: http://127.0.0.1:8000/register
- Register page par navo user banao. Pachhi dashboard khulse.
- Sign out kari login page thi fari login kari shako.

6) JO 500 SERVER ERROR AAVE
---------------------------
- php artisan serve chalti terminal ma error joi lo.
- Biji terminal ma aa command chalaavo:
  Get-Content .\storage\logs\laravel.log -Tail 60
- .env ma APP_DEBUG=true ane APP_KEY khali na hoy te check karo.
- Pachhi:
  php artisan optimize:clear
- Aa ZIP setup pachi pan error aave to laravel.log ni last 30-60 lines moklo.
  .env file / database password kyarey mokalsho nahi.

WARNING
-------
php artisan migrate:fresh na chalaavsho; te existing database tables ane data delete kare chhe.
