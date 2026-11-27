<?php

final class ProfileController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $this->render('profile/index', ['user' => $_SESSION['user']]);
    }
}
