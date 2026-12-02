<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/middleware/AuthMiddleware.php';
require_once APP_PATH . '/models/Engagement.php';
require_once APP_PATH . '/models/Resource.php';

final class EngagementController extends Controller
{
    private Engagement $engagement;
    private Resource $resources;

    public function __construct()
    {
        $this->engagement = new Engagement();
        $this->resources = new Resource();
    }

    public function toggleBookmark(): void
    {
        AuthMiddleware::requireLogin();

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $user = AuthMiddleware::user();
        $resourceId = (int) ($_POST['resource_id'] ?? 0);

        if ($this->resources->findPublished($resourceId) === null) {
            http_response_code(404);
            return;
        }

        $saved = $this->engagement->toggleBookmark($resourceId, (int) $user['id']);
        $this->flash('success', $saved ? 'Resource saved.' : 'Resource removed from saved materials.');
        $this->redirect('resources/show?id=' . $resourceId);
    }

    public function saveReview(): void
    {
        AuthMiddleware::requireLogin();

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $user = AuthMiddleware::user();
        $resourceId = (int) ($_POST['resource_id'] ?? 0);
        $rating = (int) ($_POST['rating'] ?? 0);
        $comment = trim((string) ($_POST['comment'] ?? ''));

        if ($this->resources->findPublished($resourceId) === null) {
            http_response_code(404);
            return;
        }
        if ($rating < 1 || $rating > 5) {
            $this->flash('error', 'Choose a rating from 1 to 5.');
            $this->redirect('resources/show?id=' . $resourceId);
        }
        if (mb_strlen($comment) > 2000) {
            $this->flash('error', 'Review text must be 2000 characters or fewer.');
            $this->redirect('resources/show?id=' . $resourceId);
        }

        $this->engagement->saveReview($resourceId, (int) $user['id'], $rating, $comment);
        $this->flash('success', 'Your review was saved.');
        $this->redirect('resources/show?id=' . $resourceId);
    }

    public function deleteReview(): void
    {
        AuthMiddleware::requireLogin();

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $user = AuthMiddleware::user();
        $resourceId = (int) ($_POST['resource_id'] ?? 0);
        $this->engagement->deleteReview($resourceId, (int) $user['id']);
        $this->flash('success', 'Your review was removed.');
        $this->redirect('resources/show?id=' . $resourceId);
    }

    public function bookmarks(): void
    {
        AuthMiddleware::requireLogin();
        $user = AuthMiddleware::user();

        $this->view('bookmarks/index', [
            'pageTitle' => 'Saved Resources',
            'resources' => $this->engagement->listBookmarks((int) $user['id']),
        ]);
    }

    public function downloads(): void
    {
        AuthMiddleware::requireLogin();
        $user = AuthMiddleware::user();

        $this->view('dashboard/downloads', [
            'pageTitle' => 'Download History',
            'downloads' => $this->engagement->listDownloads((int) $user['id']),
        ]);
    }
}
