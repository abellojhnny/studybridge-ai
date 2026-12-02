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
    <main class="container py-4 py-lg-5">
        <a class="back-link" href="<?= $this->escape(BASE_URL) ?>/resources"><i class="bi bi-arrow-left"></i>Back to library</a>

        <article class="resource-detail">
            <header>
                <div>
                    <p class="resource-kicker"><?= $this->escape(strtoupper($resource['resource_type'])) ?></p>
                    <h1><?= $this->escape($resource['title']) ?></h1>
                </div>
                <span class="verification status-<?= strtolower(str_replace('_', '-', $resource['verification_status'])) ?>"><?= $this->escape(str_replace('_', ' ', $resource['verification_status'])) ?></span>
            </header>

            <div class="resource-detail-grid">
                <section>
                    <h2>About this resource</h2>
                    <p class="resource-description"><?= nl2br($this->escape($resource['description'] ?: 'No description provided.')) ?></p>

                    <dl class="metadata-grid">
                        <div><dt>Subject</dt><dd><?= $this->escape($resource['subject_name'] ?: 'Unspecified') ?></dd></div>
                        <div><dt>Course</dt><dd><?= $this->escape($resource['course_name'] ?: 'General') ?></dd></div>
                        <div><dt>Topic</dt><dd><?= $this->escape($resource['topic'] ?: 'Unspecified') ?></dd></div>
                        <div><dt>Education level</dt><dd><?= $this->escape($resource['education_level'] ?: 'Unspecified') ?></dd></div>
                        <div><dt>Academic year</dt><dd><?= $this->escape($resource['academic_year'] ?: 'Unspecified') ?></dd></div>
                        <div><dt>Language</dt><dd><?= $this->escape($resource['language']) ?></dd></div>
                        <div><dt>School</dt><dd><?= $this->escape($resource['school_name'] ?: 'Unspecified') ?></dd></div>
                        <div><dt>Downloads</dt><dd><?= (int) $resource['download_count'] ?></dd></div>
                    </dl>
                </section>

                <aside class="download-panel">
                    <i class="bi bi-file-earmark-text"></i>
                    <h2>Document</h2>
                    <?php if ($file): ?>
                        <p><?= $this->escape($file['original_name']) ?></p>
                        <p class="small text-secondary"><?= $this->escape(number_format(((int) $file['file_size']) / 1048576, 2)) ?> MB</p>
                        <?php if (!empty($user)): ?>
                            <a class="btn btn-primary" href="<?= $this->escape(BASE_URL) ?>/resources/download?id=<?= (int) $resource['id'] ?>"><i class="bi bi-download me-1"></i>Download</a>
                        <?php else: ?>
                            <a class="btn btn-primary" href="<?= $this->escape(BASE_URL) ?>/login">Sign in to download</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <p>File unavailable</p>
                    <?php endif; ?>
                </aside>
            </div>
        </article>
    </main>
</body>
</html>
