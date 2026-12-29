# employee_management – Employee Management starter

## Run on Windows (XAMPP / Laragon)

1. Extract `employee_management_improved.zip`.
2. Open the extracted `employee_management` folder in VS Code.
3. Start Apache and MySQL from XAMPP (or start your Laragon services).
4. Open phpMyAdmin (`http://localhost/phpmyadmin`) and create a database named `employee_management`.
5. In the project folder, copy `.env.example` and name the copy `.env`.
6. Open `.env` and confirm these database settings match your local MySQL setup:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=employee_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Open a terminal in the project folder and run:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

8. Open `http://127.0.0.1:8000`.

## Application flow

- `/` – public landing / home page
- `/login` – sign-in page
- `/register` – create an account
- After a successful login or registration, the user is sent to `/dashboard`.
- `/dashboard` is protected by Laravel authentication. Use **Sign out** to return to the home page.

## Notes

- The project uses Laravel's built-in session authentication and the existing `users` migration. Passwords are hashed; login sessions are regenerated on sign-in and invalidated on sign-out.
- Create your own `.env` from `.env.example`; the uploaded `.env` is intentionally not included in the improved archive so local secrets are not redistributed.
- The dashboard is a polished starter area. Employee records, departments, attendance and leave workflows are not present in the original project and have not been fabricated; they can be implemented as the next development phase.
