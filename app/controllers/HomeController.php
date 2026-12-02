<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'pageTitle' => 'StudyBridge AI Foundation',
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
