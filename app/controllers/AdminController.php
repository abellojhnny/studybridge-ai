<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/middleware/AuthMiddleware.php';
require_once APP_PATH . '/models/Admin.php';

final class AdminController extends Controller
{
    private Admin $admin;

    public function __construct()
    {
        $this->admin = new Admin();
    }

    public function dashboard(): void
    {
        AuthMiddleware::requireRole(['admin']);

        $this->view('admin/dashboard', [
            'pageTitle' => 'Administrator Dashboard',
            'metrics' => $this->admin->metrics(),
        ]);
    }

    public function users(): void
    {
        AuthMiddleware::requireRole(['admin']);

        $this->view('admin/users', [
            'pageTitle' => 'User Management',
            'users' => $this->admin->listUsers(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function updateUser(): void
    {
        AuthMiddleware::requireRole(['admin']);

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $user = AuthMiddleware::user();
        $success = $this->admin->updateUser(
            (int) ($_POST['id'] ?? 0),
            (int) $user['id'],
            (string) ($_POST['role'] ?? ''),
            (string) ($_POST['status'] ?? '')
        );

        $this->flash($success ? 'success' : 'error', $success ? 'User updated.' : 'Invalid user role or status.');
        $this->redirect('admin/users');
    }

    public function resources(): void
    {
        AuthMiddleware::requireRole(['admin']);

        $this->view('admin/resources', [
            'pageTitle' => 'Resource Moderation',
            'resources' => $this->admin->moderationQueue(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function updateResource(): void
    {
        AuthMiddleware::requireRole(['admin']);

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $user = AuthMiddleware::user();
        $success = $this->admin->updateResource(
            (int) ($_POST['id'] ?? 0),
            (int) $user['id'],
            (string) ($_POST['status'] ?? ''),
            trim((string) ($_POST['notes'] ?? '')) ?: null
        );

        $this->flash($success ? 'success' : 'error', $success ? 'Resource moderation updated.' : 'Invalid resource status.');
        $this->redirect('admin/resources');
    }

    public function reports(): void
    {
        AuthMiddleware::requireRole(['admin']);

        $this->view('admin/reports', [
            'pageTitle' => 'Reports Management',
            'reports' => $this->admin->listReports(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function updateReport(): void
    {
        AuthMiddleware::requireRole(['admin']);

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $user = AuthMiddleware::user();
        $success = $this->admin->updateReport(
            (int) ($_POST['id'] ?? 0),
            (int) $user['id'],
            (string) ($_POST['status'] ?? ''),
            trim((string) ($_POST['resolution_notes'] ?? ''))
        );

        $this->flash($success ? 'success' : 'error', $success ? 'Report updated.' : 'Invalid report status.');
        $this->redirect('admin/reports');
    }

    public function organizations(): void
    {
        AuthMiddleware::requireRole(['admin']);

        $this->view('admin/organizations', [
            'pageTitle' => 'Organization Management',
            'organizations' => $this->admin->listOrganizations(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function updateOrganization(): void
    {
        AuthMiddleware::requireRole(['admin']);

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $user = AuthMiddleware::user();
        $success = $this->admin->updateOrganization(
            (int) ($_POST['id'] ?? 0),
            (int) $user['id'],
            ($_POST['verified'] ?? '0') === '1',
            (string) ($_POST['status'] ?? '')
        );

        $this->flash($success ? 'success' : 'error', $success ? 'Organization updated.' : 'Invalid organization status.');
        $this->redirect('admin/organizations');
    }
}
