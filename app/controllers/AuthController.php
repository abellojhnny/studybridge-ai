<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/middleware/AuthMiddleware.php';
require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/Lookup.php';

final class AuthController extends Controller
{
    private User $users;
    private Lookup $lookup;

    public function __construct()
    {
        $this->users = new User();
        $this->lookup = new Lookup();
    }

    public function login(): void
    {
        AuthMiddleware::guestOnly();

        if ($this->isPost()) {
            $this->handleLogin();
            return;
        }

        $this->view('auth/login', [
            'pageTitle' => 'Login',
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function register(): void
    {
        AuthMiddleware::guestOnly();

        if ($this->isPost()) {
            $this->handleRegister();
            return;
        }

        $this->view('auth/register', [
            'pageTitle' => 'Create Account',
            'csrfToken' => $this->csrfToken(),
            'schools' => $this->lookup->schools(),
            'courses' => $this->lookup->courses(),
        ]);
    }

    public function logout(): void
    {
        AuthMiddleware::requireLogin();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
        $this->redirect('login');
    }

    public function forgotPassword(): void
    {
        AuthMiddleware::guestOnly();

        if ($this->isPost()) {
            if (!$this->verifyCsrfToken()) {
                $this->view('auth/forgot-password', [
                    'pageTitle' => 'Forgot Password',
                    'csrfToken' => $this->csrfToken(),
                    'error' => 'Your session expired. Please try again.',
                ]);
                return;
            }

            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $user = $this->users->findByEmail($email);
            $resetUrl = null;

            if ($user !== null) {
                $token = $this->users->createPasswordResetToken((int) $user['id']);
                $resetUrl = BASE_URL . '/reset-password?token=' . urlencode($token);

                if (APP_ENV === 'development') {
                    error_log('STUDYBRIDGE AI development password reset link: ' . $resetUrl);
                }
            }

            $this->view('auth/forgot-password', [
                'pageTitle' => 'Forgot Password',
                'csrfToken' => $this->csrfToken(),
                'success' => 'If an account exists for that email, password reset instructions will be sent.',
                'developmentResetUrl' => APP_ENV === 'development' ? $resetUrl : null,
            ]);
            return;
        }

        $this->view('auth/forgot-password', [
            'pageTitle' => 'Forgot Password',
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function resetPassword(): void
    {
        AuthMiddleware::guestOnly();
        $token = (string) ($_REQUEST['token'] ?? '');

        if ($token === '') {
            $this->view('auth/reset-password', [
                'pageTitle' => 'Reset Password',
                'csrfToken' => $this->csrfToken(),
                'error' => 'This reset link is invalid or incomplete.',
            ]);
            return;
        }

        $user = $this->users->findPasswordResetUser($token);

        if ($user === null) {
            $this->view('auth/reset-password', [
                'pageTitle' => 'Reset Password',
                'csrfToken' => $this->csrfToken(),
                'error' => 'This reset link is invalid, expired, or already used.',
            ]);
            return;
        }

        if ($this->isPost()) {
            if (!$this->verifyCsrfToken()) {
                $this->view('auth/reset-password', [
                    'pageTitle' => 'Reset Password',
                    'csrfToken' => $this->csrfToken(),
                    'error' => 'Your session expired. Please try again.',
                    'token' => $token,
                ]);
                return;
            }

            $password = (string) ($_POST['password'] ?? '');
            $confirmation = (string) ($_POST['password_confirmation'] ?? '');

            if (mb_strlen($password) < 10
                || !preg_match('/[A-Z]/', $password)
                || !preg_match('/[a-z]/', $password)
                || !preg_match('/[0-9]/', $password)
                || !hash_equals($password, $confirmation)) {
                $this->view('auth/reset-password', [
                    'pageTitle' => 'Reset Password',
                    'csrfToken' => $this->csrfToken(),
                    'error' => 'Use 10+ characters with uppercase, lowercase, and numbers, and match the confirmation.',
                    'token' => $token,
                ]);
                return;
            }

            try {
                $this->users->consumePasswordResetToken((int) $user['id'], $token, $password);
            } catch (Throwable $exception) {
                $this->view('auth/reset-password', [
                    'pageTitle' => 'Reset Password',
                    'csrfToken' => $this->csrfToken(),
                    'error' => 'This reset link is invalid or has already been used.',
                ]);
                return;
            }

            $this->view('auth/reset-password', [
                'pageTitle' => 'Reset Password',
                'csrfToken' => $this->csrfToken(),
                'success' => 'Your password was updated. You can now sign in.',
            ]);
            return;
        }

        $this->view('auth/reset-password', [
            'pageTitle' => 'Reset Password',
            'csrfToken' => $this->csrfToken(),
            'token' => $token,
        ]);
    }

    private function handleLogin(): void
    {
        if (!$this->verifyCsrfToken()) {
            $this->view('auth/login', [
                'pageTitle' => 'Login',
                'csrfToken' => $this->csrfToken(),
                'error' => 'Your session expired. Please try again.',
            ]);
            return;
        }

        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $this->view('auth/login', [
                'pageTitle' => 'Login',
                'csrfToken' => $this->csrfToken(),
                'error' => 'Enter a valid email and password.',
            ]);
            return;
        }

        $user = $this->users->findByEmail($email);
        if ($user === null || !password_verify($password, $user['password_hash'])) {
            $this->view('auth/login', [
                'pageTitle' => 'Login',
                'csrfToken' => $this->csrfToken(),
                'error' => 'Incorrect email or password.',
            ]);
            return;
        }

        if (!in_array($user['status'], ['active', 'pending'], true)) {
            $this->view('auth/login', [
                'pageTitle' => 'Login',
                'csrfToken' => $this->csrfToken(),
                'error' => 'This account is unavailable. Contact an administrator.',
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => trim($user['first_name'] . ' ' . $user['last_name']),
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        $this->users->updateLastLogin((int) $user['id']);

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $this->users->updatePassword((int) $user['id'], $password);
        }

        $this->redirect('dashboard');
    }

    private function handleRegister(): void
    {
        if (!$this->verifyCsrfToken()) {
            $this->flash('error', 'Your session expired. Please try again.');
            $this->redirect('register');
        }

        $data = [
            'first_name' => trim((string) ($_POST['first_name'] ?? '')),
            'last_name' => trim((string) ($_POST['last_name'] ?? '')),
            'email' => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'password' => (string) ($_POST['password'] ?? ''),
            'password_confirmation' => (string) ($_POST['password_confirmation'] ?? ''),
            'role' => (string) ($_POST['role'] ?? 'student'),
            'school_id' => (int) ($_POST['school_id'] ?? 0),
            'course_id' => (int) ($_POST['course_id'] ?? 0),
            'year_level' => trim((string) ($_POST['year_level'] ?? '')),
            'institution_name' => trim((string) ($_POST['institution_name'] ?? '')),
            'organization_id' => 0,
        ];

        $allowedRoles = ['student', 'teacher', 'organization'];
        $errors = [];

        if (mb_strlen($data['first_name']) < 2 || mb_strlen($data['last_name']) < 2) {
            $errors[] = 'Enter your first and last name.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }
        if (mb_strlen($data['password']) < 10) {
            $errors[] = 'Password must be at least 10 characters.';
        }
        if (!preg_match('/[A-Z]/', $data['password']) || !preg_match('/[a-z]/', $data['password']) || !preg_match('/[0-9]/', $data['password'])) {
            $errors[] = 'Password must include uppercase, lowercase, and numeric characters.';
        }
        if (!hash_equals($data['password'], $data['password_confirmation'])) {
            $errors[] = 'Password confirmation does not match.';
        }
        if (!in_array($data['role'], $allowedRoles, true)) {
            $errors[] = 'Select a valid account type.';
        }
        if ($this->users->emailExists($data['email'])) {
            $errors[] = 'An account already exists with that email.';
        }

        if ($errors !== []) {
            $this->view('auth/register', [
                'pageTitle' => 'Create Account',
                'csrfToken' => $this->csrfToken(),
                'schools' => $this->lookup->schools(),
                'courses' => $this->lookup->courses(),
                'errors' => $errors,
                'old' => $data,
            ]);
            return;
        }

        $id = $this->users->create($data);
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $id,
            'name' => trim($data['first_name'] . ' ' . $data['last_name']),
            'email' => $data['email'],
            'role' => $data['role'],
        ];

        $this->redirect('dashboard');
    }
}
