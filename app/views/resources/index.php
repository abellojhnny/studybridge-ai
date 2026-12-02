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

        <form class="library-filter" method="get" action="<?= $this->escape(BASE_URL) ?>/resources">
            <div class="filter-search"><i class="bi bi-search"></i><input class="form-control" name="q" value="<?= $this->escape($filters['query']) ?>" placeholder="Search title, topic, subject, or course"></div>
            <select class="form-select" name="subject"><option value="">All subjects</option><?php foreach ($subjects as $subject): ?><option value="<?= $this->escape($subject['name']) ?>" <?= $filters['subject'] === $subject['name'] ? 'selected' : '' ?>><?= $this->escape($subject['name']) ?></option><?php endforeach; ?></select>
            <select class="form-select" name="course"><option value="">All courses</option><?php foreach ($courses as $course): ?><option value="<?= $this->escape($course['name']) ?>" <?= $filters['course'] === $course['name'] ? 'selected' : '' ?>><?= $this->escape($course['name']) ?></option><?php endforeach; ?></select>
            <select class="form-select" name="school"><option value="">All schools</option><?php foreach ($schools as $school): ?><option value="<?= $this->escape($school['name']) ?>" <?= $filters['school'] === $school['name'] ? 'selected' : '' ?>><?= $this->escape($school['name']) ?></option><?php endforeach; ?></select>
            <input class="form-control" name="education_level" value="<?= $this->escape($filters['education_level']) ?>" placeholder="Education level">
            <input class="form-control" name="academic_year" value="<?= $this->escape($filters['academic_year']) ?>" placeholder="Academic year">
            <input class="form-control" name="language" value="<?= $this->escape($filters['language']) ?>" placeholder="Language">
            <select class="form-select" name="resource_type"><option value="">All types</option><?php foreach (['document'=>'Document','module'=>'Module','lecture_notes'=>'Lecture notes','activity'=>'Activity'] as $value=>$label): ?><option value="<?= $value ?>" <?= $filters['resource_type'] === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select>
            <select class="form-select" name="sort"><option value="most_recent" <?= $filters['sort'] === 'most_recent' ? 'selected' : '' ?>>Most recent</option><option value="most_downloaded" <?= $filters['sort'] === 'most_downloaded' ? 'selected' : '' ?>>Most downloaded</option><option value="highest_rated" <?= $filters['sort'] === 'highest_rated' ? 'selected' : '' ?>>Highest rated</option><option value="most_bookmarked" <?= $filters['sort'] === 'most_bookmarked' ? 'selected' : '' ?>>Most bookmarked</option></select>
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Apply</button>
            <a class="filter-reset" href="<?= $this->escape(BASE_URL) ?>/resources">Reset</a>
        </form>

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
