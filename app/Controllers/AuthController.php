<?php

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('/dashboard');
        }
        $this->render('auth/login', ['error' => '']);
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::authenticate($email, $password);
        if ($user === null) {
            $this->render('auth/login', ['error' => 'Correo o contraseña incorrectos.']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/');
    }
}
