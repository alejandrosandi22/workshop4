<?php

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $this->render('dashboard/index', ['user' => $_SESSION['user']]);
    }
}
