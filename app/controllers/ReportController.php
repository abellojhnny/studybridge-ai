<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/middleware/AuthMiddleware.php';
require_once APP_PATH . '/models/Resource.php';
require_once CONFIG_PATH . '/database.php';

final class ReportController extends Controller
{
    private Resource $resources;

    public function __construct()
    {
        $this->resources = new Resource();
    }

    public function create(): void
    {
        AuthMiddleware::requireLogin();

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $sessionUser = AuthMiddleware::user();
        $resourceId = (int) ($_POST['resource_id'] ?? 0);
        $category = (string) ($_POST['category'] ?? '');
        $description = trim((string) ($_POST['description'] ?? ''));

        $allowed = [
            'copyright',
            'unauthorized_sharing',
            'incorrect_information',
            'inappropriate',
            'malware',
            'spam',
            'misleading_title',
        ];

        if ($this->resources->findPublished($resourceId) === null) {
            http_response_code(404);
            return;
        }
        if (!in_array($category, $allowed, true)) {
            $this->flash('error', 'Select a valid report category.');
            $this->redirect('resources/show?id=' . $resourceId);
        }
        if (mb_strlen($description) > 2000) {
            $this->flash('error', 'Report details must be 2000 characters or fewer.');
            $this->redirect('resources/show?id=' . $resourceId);
        }

        $db = Database::connect();
        $duplicate = $db->prepare(
            'SELECT id FROM reports
             WHERE resource_id = :resource_id AND reporter_id = :reporter_id
               AND category = :category AND status IN ("open","investigating","escalated")
             LIMIT 1'
        );
        $duplicate->execute([
            'resource_id' => $resourceId,
            'reporter_id' => (int) $sessionUser['id'],
            'category' => $category,
        ]);

        if ($duplicate->fetch() !== false) {
            $this->flash('success', 'A report for this category is already under review.');
            $this->redirect('resources/show?id=' . $resourceId);
        }

        $insert = $db->prepare(
            'INSERT INTO reports (resource_id, reporter_id, category, description, status)
             VALUES (:resource_id, :reporter_id, :category, :description, "open")'
        );
        $insert->execute([
            'resource_id' => $resourceId,
            'reporter_id' => (int) $sessionUser['id'],
            'category' => $category,
            'description' => $description !== '' ? $description : null,
        ]);

        $this->flash('success', 'Report submitted. An administrator will review it.');
        $this->redirect('resources/show?id=' . $resourceId);
    }
}
