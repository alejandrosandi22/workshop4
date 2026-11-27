<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/Core/Database.php';
require __DIR__ . '/Core/Router.php';
require __DIR__ . '/Core/Controller.php';
require __DIR__ . '/Models/User.php';
require __DIR__ . '/Models/Career.php';
require __DIR__ . '/Models/Course.php';
require __DIR__ . '/Controllers/AuthController.php';
require __DIR__ . '/Controllers/DashboardController.php';
require __DIR__ . '/Controllers/ProfileController.php';
require __DIR__ . '/Controllers/CourseController.php';
require __DIR__ . '/Controllers/ErrorController.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string
{
    return BASE_URL . $path;
}
