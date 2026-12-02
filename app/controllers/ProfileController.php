<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/middleware/AuthMiddleware.php';
require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/Lookup.php';

final class ProfileController extends Controller
{
    private User $users;
    private Lookup $lookup;

    public function __construct()
    {
        $this->users = new User();
        $this->lookup = new Lookup();
    }

    public function index(): void
    {
        AuthMiddleware::requireLogin();
        $sessionUser = AuthMiddleware::user();
        $user = $this->users->findById((int) $sessionUser['id']);

        if ($this->isPost()) {
            if (!$this->verifyCsrfToken()) {
                $this->flash('error', 'Your session expired. Please try again.');
                $this->redirect('profile');
            }

            $data = [
                'first_name' => trim((string) ($_POST['first_name'] ?? '')),
                'last_name' => trim((string) ($_POST['last_name'] ?? '')),
                'school_id' => (int) ($_POST['school_id'] ?? 0),
                'course_id' => (int) ($_POST['course_id'] ?? 0),
                'year_level' => trim((string) ($_POST['year_level'] ?? '')),
                'institution_name' => trim((string) ($_POST['institution_name'] ?? '')),
                'profile_picture' => $user['profile_picture'],
            ];

            $errors = [];
            if (mb_strlen($data['first_name']) < 2 || mb_strlen($data['last_name']) < 2) {
                $errors[] = 'Enter a valid first and last name.';
            }

            if (isset($_FILES['profile_picture']) && ($_FILES['profile_picture']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['profile_picture']['error'] !== UPLOAD_ERR_OK) {
                    $errors[] = 'The profile picture could not be uploaded.';
                } else {
                    $picture = $_FILES['profile_picture'];
                    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                    $mime = $this->detectMimeType((string) $picture['tmp_name']);

                    if (!isset($allowed[$mime]) || (int) $picture['size'] > 2 * 1024 * 1024) {
                        $errors[] = 'Profile picture must be JPG, PNG, or WebP and no larger than 2 MB.';
                    } else {
                        $directory = STORAGE_PATH . '/uploads/profiles';
                        if (!is_dir($directory)) {
                            if (!@mkdir($directory, 0750, true) && !is_dir($directory)) {
                                error_log('STUDYBRIDGE AI: Profile directory creation denied: ' . $directory);
                                $errors[] = 'Protected profile storage could not be prepared.';
                            }
                        }

                        if (!isset($errors) || $errors === [] || !in_array('Protected profile storage could not be prepared.', $errors, true)) {
                            if (!is_writable($directory)) {
                                error_log('STUDYBRIDGE AI: Profile directory is not writable: ' . $directory);
                                $errors[] = 'Protected profile storage is not writable.';
                            }
                        }

                        if (!in_array('Protected profile storage could not be prepared.', $errors, true)
                            && !in_array('Protected profile storage is not writable.', $errors, true)) {
                            $storedName = bin2hex(random_bytes(18)) . '.' . $allowed[$mime];
                            $storedPath = $directory . '/' . $storedName;
                            if (!move_uploaded_file((string) $picture['tmp_name'], $storedPath)) {
                                $errors[] = 'The profile picture could not be stored.';
                            } else {
                                if (!empty($data['profile_picture'])) {
                                    $oldPath = STORAGE_PATH . '/uploads/profiles/' . basename($data['profile_picture']);
                                    if (is_file($oldPath)) {
                                        @unlink($oldPath);
                                    }
                                }
                                $data['profile_picture'] = $storedName;
                            }
                        }
                    }
                }
            }

            if ($errors !== []) {
                $this->view('profile/index', [
                    'pageTitle' => 'Profile Settings',
                    'user' => $user,
                    'schools' => $this->lookup->schools(),
                    'courses' => $this->lookup->courses(),
                    'csrfToken' => $this->csrfToken(),
                    'errors' => $errors,
                    'old' => $data,
                ]);
                return;
            }

            $this->users->updateProfile((int) $user['id'], $data);
            $_SESSION['user']['name'] = trim($data['first_name'] . ' ' . $data['last_name']);
            $this->flash('success', 'Profile updated.');
            $this->redirect('profile');
        }

        $this->view('profile/index', [
            'pageTitle' => 'Profile Settings',
            'user' => $user,
            'schools' => $this->lookup->schools(),
            'courses' => $this->lookup->courses(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function picture(): void
    {
        AuthMiddleware::requireLogin();
        $sessionUser = AuthMiddleware::user();
        $user = $this->users->findById((int) $sessionUser['id']);
        $storedName = basename((string) ($user['profile_picture'] ?? ''));

        if ($storedName === '') {
            http_response_code(404);
            return;
        }

        $path = STORAGE_PATH . '/uploads/profiles/' . $storedName;
        $realPath = realpath($path);
        $root = realpath(STORAGE_PATH);

        if ($realPath === false || $root === false || !str_starts_with($realPath, rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)) {
            http_response_code(404);
            return;
        }

        $mime = $this->detectMimeType($realPath);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            http_response_code(404);
            return;
        }

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($realPath));
        header('Cache-Control: private, max-age=3600');
        readfile($realPath);
        exit;
    }

    private function detectMimeType(string $path): string
    {
        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($fileInfo === false) {
            return '';
        }

        $mime = finfo_file($fileInfo, $path);
        finfo_close($fileInfo);

        return is_string($mime) ? $mime : '';
    }
}
