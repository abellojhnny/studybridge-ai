<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/middleware/AuthMiddleware.php';
require_once APP_PATH . '/models/Resource.php';
require_once APP_PATH . '/models/Lookup.php';
require_once APP_PATH . '/models/Verification.php';
require_once APP_PATH . '/models/Engagement.php';
require_once APP_PATH . '/services/DocumentExtractionService.php';
require_once APP_PATH . '/services/DocumentAnalysisService.php';

final class ResourceController extends Controller
{
    private Resource $resources;
    private Lookup $lookup;
    private Verification $verification;
    private Engagement $engagement;

    public function __construct()
    {
        $this->resources = new Resource();
        $this->lookup = new Lookup();
        $this->verification = new Verification();
        $this->engagement = new Engagement();
    }

    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 12;
        $offset = ($page - 1) * $limit;
        $filters = [
            'query' => trim((string) ($_GET['q'] ?? '')),
            'subject' => trim((string) ($_GET['subject'] ?? '')),
            'course' => trim((string) ($_GET['course'] ?? '')),
            'school' => trim((string) ($_GET['school'] ?? '')),
            'education_level' => trim((string) ($_GET['education_level'] ?? '')),
            'academic_year' => trim((string) ($_GET['academic_year'] ?? '')),
            'language' => trim((string) ($_GET['language'] ?? '')),
            'resource_type' => trim((string) ($_GET['resource_type'] ?? '')),
            'sort' => (string) ($_GET['sort'] ?? 'most_recent'),
        ];

        $resources = $this->engagement->searchResources($filters, $limit, $offset);
        $total = $this->engagement->countSearch($filters);

        $this->view('resources/index', [
            'pageTitle' => 'Learning Resources',
            'resources' => $resources,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($total / $limit)),
            'filters' => $filters,
            'subjects' => $this->lookup->subjects(),
            'courses' => $this->lookup->courses(),
            'schools' => $this->lookup->schools(),
            'user' => AuthMiddleware::user(),
        ]);
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $resource = $this->resources->findPublished($id);

        if ($resource === null) {
            http_response_code(404);
            require APP_PATH . '/views/errors/404.php';
            return;
        }

        $user = AuthMiddleware::user();
        $this->view('resources/show', [
            'pageTitle' => $resource['title'],
            'resource' => $resource,
            'file' => $this->resources->getFile($id),
            'user' => $user,
            'csrfToken' => $this->csrfToken(),
            'bookmarked' => $user ? $this->engagement->isBookmarked($id, (int) $user['id']) : false,
            'reviews' => $this->engagement->listReviews($id),
            'userReview' => $user ? $this->engagement->findUserReview($id, (int) $user['id']) : null,
        ]);
    }

    public function create(): void
    {
        AuthMiddleware::requireLogin();

        if ($this->isPost()) {
            $this->handleCreate();
            return;
        }

        $this->view('uploads/create', [
            'pageTitle' => 'Upload Resource',
            'csrfToken' => $this->csrfToken(),
            'schools' => $this->lookup->schools(),
            'courses' => $this->lookup->courses(),
            'subjects' => $this->lookup->subjects(),
            'categories' => $this->lookup->categories(),
        ]);
    }

    public function myUploads(): void
    {
        AuthMiddleware::requireLogin();
        $user = AuthMiddleware::user();

        $this->view('uploads/index', [
            'pageTitle' => 'My Uploads',
            'resources' => $this->resources->listOwned((int) $user['id']),
            'user' => $user,
        ]);
    }

    public function edit(): void
    {
        AuthMiddleware::requireLogin();
        $user = AuthMiddleware::user();
        $id = (int) ($_GET['id'] ?? 0);
        $resource = $this->resources->findOwned($id, (int) $user['id']);

        if ($resource === null) {
            http_response_code(404);
            require APP_PATH . '/views/errors/404.php';
            return;
        }

        if ($this->isPost()) {
            if (!$this->verifyCsrfToken()) {
                $this->flash('error', 'Your session expired. Please try again.');
                $this->redirect('resources/edit?id=' . $id);
            }

            $data = $this->validatedMetadata(false);
            if (isset($data['errors'])) {
                $this->view('uploads/edit', [
                    'pageTitle' => 'Edit Resource',
                    'csrfToken' => $this->csrfToken(),
                    'resource' => $resource,
                    'schools' => $this->lookup->schools(),
                    'courses' => $this->lookup->courses(),
                    'subjects' => $this->lookup->subjects(),
                    'categories' => $this->lookup->categories(),
                    'errors' => $data['errors'],
                ]);
                return;
            }

            $this->resources->updateOwned($id, (int) $user['id'], $data);
            $this->flash('success', 'Resource updated and queued for review.');
            $this->redirect('uploads');
        }

        $this->view('uploads/edit', [
            'pageTitle' => 'Edit Resource',
            'csrfToken' => $this->csrfToken(),
            'resource' => $resource,
            'schools' => $this->lookup->schools(),
            'courses' => $this->lookup->courses(),
            'subjects' => $this->lookup->subjects(),
            'categories' => $this->lookup->categories(),
        ]);
    }

    public function delete(): void
    {
        AuthMiddleware::requireLogin();

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $user = AuthMiddleware::user();
        $id = (int) ($_POST['id'] ?? 0);

        if ($this->resources->deleteOwned($id, (int) $user['id'])) {
            $this->flash('success', 'Resource deleted.');
        } else {
            $this->flash('error', 'Resource could not be deleted.');
        }

        $this->redirect('uploads');
    }

    public function analysis(): void
    {
        AuthMiddleware::requireLogin();
        $user = AuthMiddleware::user();
        $id = (int) ($_GET['id'] ?? 0);
        $resource = $this->resources->findOwned($id, (int) $user['id']);

        if ($resource === null) {
            http_response_code(404);
            require APP_PATH . '/views/errors/404.php';
            return;
        }

        $this->view('uploads/analysis', [
            'pageTitle' => 'AI Analysis Result',
            'resource' => $resource,
            'csrfToken' => $this->csrfToken(),
            'latest' => $this->verification->getLatest($id),
            'history' => $this->verification->getHistory($id),
        ]);
    }

    public function retryAnalysis(): void
    {
        AuthMiddleware::requireLogin();

        if (!$this->isPost() || !$this->verifyCsrfToken()) {
            http_response_code(405);
            return;
        }

        $user = AuthMiddleware::user();
        $id = (int) ($_POST['id'] ?? 0);
        $resource = $this->resources->findOwned($id, (int) $user['id']);

        if ($resource === null) {
            http_response_code(404);
            return;
        }

        $file = $this->resources->getFile($id);
        if ($file !== null) {
            $this->runAnalysis(
                $id,
                (string) $file['storage_path'],
                (string) $file['mime_type'],
                [
                    'title' => $resource['title'],
                    'subject' => $resource['subject_name'] ?? '',
                    'course' => $resource['course_name'] ?? '',
                ],
                (int) $user['id'],
                'uploader'
            );
        }

        $this->flash('success', 'Document analysis was retried.');
        $this->redirect('resources/analysis?id=' . $id);
    }

    public function download(): void
    {
        AuthMiddleware::requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        $resource = $this->resources->findPublished($id);

        if ($resource === null) {
            http_response_code(404);
            return;
        }

        $file = $this->resources->getFile($id);
        if ($file === null) {
            http_response_code(404);
            return;
        }

        $path = realpath((string) $file['storage_path']);
        $storageRoot = realpath(STORAGE_PATH);

        if ($path === false
            || $storageRoot === false
            || !str_starts_with($path, rtrim($storageRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)
            || !is_file($path)
        ) {
            http_response_code(404);
            return;
        }

        $user = AuthMiddleware::user();
        $this->resources->recordDownload($id, $user ? (int) $user['id'] : null, (string) ($_SERVER['REMOTE_ADDR'] ?? ''));

        header('Content-Type: ' . $file['mime_type']);
        header('Content-Length: ' . filesize($path));
        header('Content-Disposition: attachment; filename="' . $this->safeDownloadName((string) $file['original_name']) . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    private function handleCreate(): void
    {
        if (!$this->verifyCsrfToken()) {
            $this->flash('error', 'Your session expired. Please try again.');
            $this->redirect('uploads/create');
        }

        $data = $this->validatedMetadata(true);
        if (isset($data['errors'])) {
            $this->renderCreateErrors($data['errors']);
            return;
        }

        if (!isset($_FILES['document']) || ($_FILES['document']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->renderCreateErrors(['The document file could not be uploaded.']);
            return;
        }

        $upload = $_FILES['document'];
        $allowedExtensions = ['pdf' => 'application/pdf', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation'];
        $originalName = basename((string) $upload['name']);
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!isset($allowedExtensions[$extension])) {
            $this->renderCreateErrors(['Only PDF, DOCX, and PPTX files are allowed.']);
            return;
        }

        $mimeType = $this->detectMimeType((string) $upload['tmp_name']);
        $validMime = $mimeType === $allowedExtensions[$extension];

        if ($extension === 'docx' && $validMime === false) {
            $validMime = $mimeType === 'application/zip' && $this->isValidDocx((string) $upload['tmp_name']);
        }

        if ($extension === 'pptx' && $validMime === false) {
            $validMime = $mimeType === 'application/zip' && $this->isValidPptx((string) $upload['tmp_name']);
        }

        if (!$validMime) {
            $this->renderCreateErrors(['The uploaded file MIME type does not match a supported document.']);
            return;
        }

        if ($extension === 'docx' && !$this->isValidDocx((string) $upload['tmp_name'])) {
            $this->renderCreateErrors(['The uploaded DOCX archive is incomplete or invalid.']);
            return;
        }

        if ($extension === 'pptx' && !$this->isValidPptx((string) $upload['tmp_name'])) {
            $this->renderCreateErrors(['The uploaded PPTX archive is incomplete or invalid.']);
            return;
        }

        $fileSize = (int) $upload['size'];
        if ($fileSize < 1 || $fileSize > 25 * 1024 * 1024) {
            $this->renderCreateErrors(['The file must be larger than 0 bytes and no more than 25 MB.']);
            return;
        }

        $fileHash = hash_file('sha256', (string) $upload['tmp_name']);
        if ($fileHash === false) {
            $this->renderCreateErrors(['The uploaded file could not be verified.']);
            return;
        }

        $duplicate = $this->resources->findDuplicateHash($fileHash);
        if ($duplicate !== null) {
            $this->renderCreateErrors(['A resource with this identical file already exists. It was not uploaded again.']);
            return;
        }

        $storageDirectory = STORAGE_PATH . '/uploads/resources';
        if (!is_dir($storageDirectory) && !mkdir($storageDirectory, 0750, true)) {
            $this->renderCreateErrors(['The server could not prepare protected file storage.']);
            return;
        }

        $storedName = bin2hex(random_bytes(24)) . '.' . $extension;
        $storagePath = $storageDirectory . '/' . $storedName;

        if (!move_uploaded_file((string) $upload['tmp_name'], $storagePath)) {
            $this->renderCreateErrors(['The server could not store the uploaded document.']);
            return;
        }

        $data['uploader_id'] = (int) AuthMiddleware::user()['id'];
        $data['original_name'] = $originalName;
        $data['stored_name'] = $storedName;
        $data['storage_path'] = $storagePath;
        $data['mime_type'] = $mimeType;
        $data['file_size'] = $fileSize;
        $data['file_hash'] = $fileHash;

        try {
            $data['subject'] = $this->lookup->subjectName($data['subject_id']);
            $data['course'] = $this->lookup->courseName($data['course_id']);
            $resourceId = $this->resources->create($data);
            $this->runAnalysis($resourceId, $storagePath, $mimeType, $data, (int) $data['uploader_id'], 'uploader');
        } catch (Throwable $exception) {
            @unlink($storagePath);
            error_log('STUDYBRIDGE AI Resource Create Error: ' . $exception->getMessage());
            $this->renderCreateErrors(['The resource could not be saved. Please try again.']);
            return;
        }

        $this->flash('success', 'Resource uploaded and analyzed. Review the verification result.');
        $this->redirect('uploads');
    }

    private function runAnalysis(int $resourceId, string $path, string $mimeType, array $declared, int $actorId, string $source): void
    {
        $extractor = new DocumentExtractionService();
        $extraction = $extractor->extract($path, $mimeType);

        if ($extraction['success'] !== true) {
            $result = [
                'detected_title' => null,
                'detected_subject' => null,
                'detected_course' => null,
                'detected_topics' => [],
                'detected_description' => null,
                'confidence_score' => null,
                'status' => 'PROCESSING_FAILED',
                'explanation' => $extraction['error'],
                'analyzer_mode' => 'basic_fallback',
            ];
            $this->verification->record($resourceId, $result, null, [
                'actor_id' => $actorId,
                'source' => $source,
                'sample' => $extraction['text'],
            ]);
            return;
        }

        $textDirectory = STORAGE_PATH . '/extracted/resources';
        if (!is_dir($textDirectory)) {
            mkdir($textDirectory, 0750, true);
        }

        $textPath = $textDirectory . '/' . $resourceId . '-' . bin2hex(random_bytes(12)) . '.txt';
        file_put_contents($textPath, $extraction['text'], LOCK_EX);

        $analyzer = new DocumentAnalysisService();
        $result = $analyzer->analyze($extraction['text'], [
            'title' => $declared['title'],
            'subject' => $declared['subject'],
            'course' => $declared['course'],
        ]);

        $this->verification->record($resourceId, $result, $textPath, [
            'actor_id' => $actorId,
            'source' => $source,
            'sample' => mb_substr($extraction['text'], 0, 5000),
        ]);
    }

    private function validatedMetadata(bool $includePermission): array
    {
        $data = [
            'title' => trim((string) ($_POST['title'] ?? '')), 
            'description' => trim((string) ($_POST['description'] ?? '')),
            'topic' => trim((string) ($_POST['topic'] ?? '')),
            'school_id' => (int) ($_POST['school_id'] ?? 0),
            'course_id' => (int) ($_POST['course_id'] ?? 0),
            'subject_id' => (int) ($_POST['subject_id'] ?? 0),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'education_level' => trim((string) ($_POST['education_level'] ?? '')),
            'academic_year' => trim((string) ($_POST['academic_year'] ?? '')),
            'language' => trim((string) ($_POST['language'] ?? 'English')),
            'resource_type' => trim((string) ($_POST['resource_type'] ?? 'document')),
        ];

        $errors = [];
        if (mb_strlen($data['title']) < 5 || mb_strlen($data['title']) > 255) {
            $errors[] = 'Title must be between 5 and 255 characters.';
        }
        if (mb_strlen($data['description']) < 20) {
            $errors[] = 'Description must be at least 20 characters.';
        }
        if ($data['subject_id'] < 1) {
            $errors[] = 'Select a subject.';
        }
        if ($includePermission && ($_POST['permission_confirmed'] ?? '') !== '1') {
            $errors[] = 'You must confirm ownership or permission to share this resource.';
        }

        if ($errors !== []) {
            $data['errors'] = $errors;
        }

        return $data;
    }

    private function renderCreateErrors(array $errors): void
    {
        $this->view('uploads/create', [
            'pageTitle' => 'Upload Resource',
            'csrfToken' => $this->csrfToken(),
            'schools' => $this->lookup->schools(),
            'courses' => $this->lookup->courses(),
            'subjects' => $this->lookup->subjects(),
            'categories' => $this->lookup->categories(),
            'errors' => $errors,
            'old' => $_POST,
        ]);
    }

    private function isValidDocx(string $path): bool
    {
        $zip = new ZipArchive();
        $opened = $zip->open($path);

        if ($opened !== true) {
            return false;
        }

        $documentXml = $zip->locateName('word/document.xml');
        $zip->close();

        return $documentXml !== false;
    }

    private function isValidPptx(string $path): bool
    {
        $zip = new ZipArchive();
        $opened = $zip->open($path);

        if ($opened !== true) {
            return false;
        }

        $foundSlide = false;
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index);
            if ($name !== false && preg_match('#^ppt/slides/slide\d+\.xml$#', $name)) {
                $foundSlide = true;
                break;
            }
        }

        $zip->close();
        return $foundSlide;
    }

    private function detectMimeType(string $path): string
    {
        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($fileInfo === false) {
            return '';
        }

        $mimeType = finfo_file($fileInfo, $path);
        finfo_close($fileInfo);

        return is_string($mimeType) ? $mimeType : '';
    }

    private function safeDownloadName(string $name): string
    {
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($name));
        return $name ?: 'studybridge-resource.pdf';
    }
}
