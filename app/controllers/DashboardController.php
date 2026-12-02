<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/middleware/AuthMiddleware.php';

final class DashboardController extends Controller
{
    public function index(): void
    {
        AuthMiddleware::requireLogin();

        $this->view('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'user' => AuthMiddleware::user(),
        ]);
    }
}
