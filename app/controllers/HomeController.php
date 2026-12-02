<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/middleware/AuthMiddleware.php';
require_once APP_PATH . '/models/Engagement.php';
require_once APP_PATH . '/models/Lookup.php';

final class HomeController extends Controller
{
    public function index(): void
    {
        $engagement = new Engagement();
        $lookup = new Lookup();

        $baseFilters = [
            'query' => '',
            'subject' => '',
            'course' => '',
            'school' => '',
            'education_level' => '',
            'academic_year' => '',
            'language' => '',
            'resource_type' => '',
        ];

        $recentFilters = $baseFilters + ['sort' => 'most_recent'];
        $popularFilters = $baseFilters + ['sort' => 'most_downloaded'];

        $this->view('home/index', [
            'pageTitle' => 'StudyBridge AI',
            'csrfToken' => $this->csrfToken(),
            'user' => AuthMiddleware::user(),
            'recentResources' => $engagement->searchResources($recentFilters, 6, 0),
            'popularResources' => $engagement->searchResources($popularFilters, 6, 0),
            'subjects' => $lookup->subjects(),
            'courses' => $lookup->courses(),
            'schools' => $lookup->schools(),
            'categories' => $lookup->categories(),
        ]);
    }
}
