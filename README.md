# Workshop 4 – ISW-613

Workshop 3 (login, menú y mantenimiento de Cursos) reorganizado con el patrón **Modelo-Vista-Controlador**.

## Estructura

```
workshop4/
├── public/                  ← document root
│   ├── index.php            ← front controller y rutas
│   ├── .htaccess
│   └── css/style.css
├── app/
│   ├── bootstrap.php        ← sesión, carga de clases y helpers e() / url()
│   ├── Core/                ← Router, Database (PDO), Controller base
│   ├── Models/              ← User, Career, Course (datos y reglas, sin HTML)
│   ├── Controllers/         ← Auth, Dashboard, Profile, Course, Error (sin SQL ni HTML)
│   └── Views/               ← plantillas (solo presentación)
├── config/config.php        ← datos de conexión
└── database.sql
```

## Rutas

| URL | Verbo | Controlador::acción | Vista |
|---|---|---|---|
| `/` | GET | AuthController::showLogin | auth/login |
| `/login` | POST | AuthController::login | auth/login (si falla) |
| `/logout` | GET | AuthController::logout | — |
| `/dashboard` | GET | DashboardController::index | dashboard/index |
| `/profile` | GET | ProfileController::index | profile/index |
| `/courses` | GET | CourseController::index | courses/index |
| `/courses/create` | GET | CourseController::create | courses/create |
| `/courses` | POST | CourseController::store | redirige a /courses |
| `/courses/{id}/edit` | GET | CourseController::edit | courses/edit |
| `/courses/{id}/update` | POST | CourseController::update | redirige a /courses |
| `/courses/{id}/delete` | POST | CourseController::destroy | redirige a /courses |

## Cómo ejecutar

1. Importe `database.sql` en MySQL (phpMyAdmin o `mysql -u root -p < database.sql`).
2. Si su MySQL tiene otro usuario o contraseña, cámbielos en `config/config.php`.
3. Opción A (XAMPP): copie la carpeta a `htdocs` y abra `http://localhost/workshop4/` (requiere `mod_rewrite`).
4. Opción B (servidor de PHP): `php -S localhost:8000 -t public` y abra `http://localhost:8000`.
5. Ingrese con **admin@utn.ac.cr / admin123**.
