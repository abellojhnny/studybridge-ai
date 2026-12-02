<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/middleware/AuthMiddleware.php';
require_once APP_PATH . '/models/Dashboard.php';

final class DashboardController extends Controller
{
    public function index(): void
    {
        AuthMiddleware::requireLogin();
        $sessionUser = AuthMiddleware::user();
        $dashboard = new Dashboard();
        $userId = (int) $sessionUser['id'];

        $this->view('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'user' => $sessionUser,
            'summary' => $dashboard->summary($userId),
            'recentUploads' => $dashboard->recentUploads($userId),
            'verificationSummary' => $dashboard->verificationSummary($userId),
            'savedResources' => $dashboard->savedResources($userId),
            'recentDownloads' => $dashboard->recentDownloads($userId),
            'recommendations' => $dashboard->recommendedResources($userId),
            'popularSubjects' => $dashboard->popularSubjects(),
        ]);
    }
}
