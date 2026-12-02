<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($pageTitle) ?> | <?= $this->escape(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $this->escape(BASE_URL) ?>/assets/css/resources.css" rel="stylesheet">
</head>
<body class="resource-page">
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= $this->escape(BASE_URL) ?>/"><i class="bi bi-journal-bookmark-fill me-2"></i><?= $this->escape(APP_NAME) ?></a>
            <div class="d-flex gap-2">
                <?php if (!empty($user)): ?>
                    <a class="btn btn-light" href="<?= $this->escape(BASE_URL) ?>/uploads/create"><i class="bi bi-cloud-arrow-up me-1"></i>Upload</a>
                <?php else: ?>
                    <a class="btn btn-light" href="<?= $this->escape(BASE_URL) ?>/login">Sign in</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        <header class="resource-header mb-4">
            <div>
                <p class="resource-kicker">DISCOVER MATERIALS</p>
                <h1>Learning library</h1>
            </div>
            <span class="result-count">Page <?= (int) $page ?> of <?= (int) $totalPages ?></span>
        </header>

        <?php if ($resources === []): ?>
            <section class="empty-state">
                <i class="bi bi-journals"></i>
                <h2>No published resources yet</h2>
                <p>Approved learning materials will appear here.</p>
            </section>
        <?php else: ?>
            <div class="resource-grid">
                <?php foreach ($resources as $resource): ?>
                    <article class="resource-card">
                        <div class="resource-card-top">
                            <span class="resource-type"><i class="bi bi-file-earmark-text"></i><?= $this->escape(strtoupper($resource['resource_type'])) ?></span>
                            <span class="verification status-<?= strtolower(str_replace('_', '-', $resource['verification_status'])) ?>"><?= $this->escape(str_replace('_', ' ', $resource['verification_status'])) ?></span>
                        </div>
                        <h2><a href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $resource['id'] ?>"><?= $this->escape($resource['title']) ?></a></h2>
                        <p><?= $this->escape(mb_substr((string) $resource['description'], 0, 120)) ?></p>
                        <dl>
                            <div><dt>Subject</dt><dd><?= $this->escape($resource['subject_name'] ?: 'Unspecified') ?></dd></div>
                            <div><dt>Course</dt><dd><?= $this->escape($resource['course_name'] ?: 'General') ?></dd></div>
                        </dl>
                        <footer>
                            <span><i class="bi bi-download"></i><?= (int) $resource['download_count'] ?></span>
                            <a href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $resource['id'] ?>">View resource</a>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="resource-pagination" aria-label="Resource pages">
                    <?php if ($page > 1): ?>
                        <a href="<?= $this->escape(BASE_URL) ?>/resources?page=<?= $page - 1 ?>"><i class="bi bi-chevron-left"></i>Previous</a>
                    <?php endif; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="<?= $this->escape(BASE_URL) ?>/resources?page=<?= $page + 1 ?>">Next<i class="bi bi-chevron-right"></i></a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
