<?php

declare(strict_types=1);

/**
 * Simple PSR-4-style class autoloader and front-controller router.
 */
final class App
{
    private array $routes = [];

    public function __construct()
    {
        spl_autoload_register([$this, 'autoload']);
        $this->registerRoutes();
    }

    private function autoload(string $className): void
    {
        $prefixes = [
            '' => APP_PATH,
        ];

        foreach ($prefixes as $prefix => $baseDirectory) {
            if ($prefix !== '' && str_starts_with($className, $prefix) === false) {
                continue;
            }

            $relativeClass = $prefix === ''
                ? $className
                : substr($className, strlen($prefix));

            $file = $baseDirectory . '/' . str_replace('\\', '/', $relativeClass) . '.php';

            if (is_file($file)) {
                require_once $file;
                return;
            }
        }

        $coreFile = APP_PATH . '/core/' . $className . '.php';
        if (is_file($coreFile)) {
            require_once $coreFile;
        }
    }

    private function registerRoutes(): void
    {
        $this->get('/', 'HomeController@index');
        $this->get('/login', 'AuthController@login');
        $this->post('/login', 'AuthController@login');
        $this->get('/register', 'AuthController@register');
        $this->post('/register', 'AuthController@register');
        $this->get('/logout', 'AuthController@logout');
        $this->get('/forgot-password', 'AuthController@forgotPassword');
        $this->post('/forgot-password', 'AuthController@forgotPassword');
        $this->get('/reset-password', 'AuthController@resetPassword');
        $this->get('/profile', 'ProfileController@index');
        $this->post('/profile', 'ProfileController@index');
        $this->get('/profile/picture', 'ProfileController@picture');
        $this->post('/reset-password', 'AuthController@resetPassword');
        $this->get('/dashboard', 'DashboardController@index');
        $this->get('/resources', 'ResourceController@index');
        $this->get('/resources/show', 'ResourceController@show');
        $this->get('/resources/edit', 'ResourceController@edit');
        $this->post('/resources/edit', 'ResourceController@edit');
        $this->post('/resources/delete', 'ResourceController@delete');
        $this->get('/resources/download', 'ResourceController@download');
        $this->get('/uploads/create', 'ResourceController@create');
        $this->post('/uploads/create', 'ResourceController@create');
        $this->get('/uploads', 'ResourceController@myUploads');
        $this->get('/resources/analysis', 'ResourceController@analysis');
        $this->post('/resources/bookmark', 'EngagementController@toggleBookmark');
        $this->post('/resources/review', 'EngagementController@saveReview');
        $this->post('/resources/review/delete', 'EngagementController@deleteReview');
        $this->post('/resources/report', 'ReportController@create');
        $this->get('/bookmarks', 'EngagementController@bookmarks');
        $this->get('/downloads', 'EngagementController@downloads');
        $this->get('/admin', 'AdminController@dashboard');
        $this->get('/admin/users', 'AdminController@users');
        $this->post('/admin/users/update', 'AdminController@updateUser');
        $this->get('/admin/resources', 'AdminController@resources');
        $this->post('/admin/resources/update', 'AdminController@updateResource');
        $this->get('/admin/reports', 'AdminController@reports');
        $this->post('/admin/reports/update', 'AdminController@updateReport');
        $this->get('/admin/organizations', 'AdminController@organizations');
        $this->post('/admin/organizations/update', 'AdminController@updateOrganization');
        $this->post('/resources/analysis/retry', 'ResourceController@retryAnalysis');
    }

    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][$this->normalizePath($path)] = $handler;
    }

    public function post(string $path, string $handler): void
    {
        $this->routes['POST'][$this->normalizePath($path)] = $handler;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        $scriptDirectory = str_replace(
            '\\',
            '/',
            dirname($_SERVER['SCRIPT_NAME'] ?? '/')
        );

        if ($scriptDirectory !== '/' && $scriptDirectory !== '.') {
            $path = '/' . ltrim(substr($path, strlen(rtrim($scriptDirectory, '/'))), '/');
        }

        $path = $this->normalizePath($path);
        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            require APP_PATH . '/views/errors/404.php';
            return;
        }

        [$controllerName, $actionName] = explode('@', $handler, 2);
        $controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';

        if (!is_file($controllerFile)) {
            throw new RuntimeException('Controller not found: ' . $controllerName);
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            throw new RuntimeException('Controller class not found: ' . $controllerName);
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $actionName)) {
            throw new RuntimeException('Controller action not found: ' . $controllerName . '@' . $actionName);
        }

        $controller->{$actionName}();
    }

    private function normalizePath(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
