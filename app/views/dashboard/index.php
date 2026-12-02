<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($pageTitle) ?> | <?= $this->escape(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $this->escape(BASE_URL) ?>/assets/css/dashboard.css" rel="stylesheet">
</head>
<body class="dashboard-page">
    <header class="dashboard-topbar">
        <div class="container dashboard-nav">
            <a class="dashboard-brand" href="<?= $this->escape(BASE_URL) ?>/"><i class="bi bi-journal-bookmark-fill"></i><span><?= $this->escape(APP_NAME) ?></span></a>
            <nav>
                <a href="<?= $this->escape(BASE_URL) ?>/resources">Library</a>
                <a href="<?= $this->escape(BASE_URL) ?>/uploads">My uploads</a>
                <a href="<?= $this->escape(BASE_URL) ?>/bookmarks">Saved</a>
                <a href="<?= $this->escape(BASE_URL) ?>/profile">Profile</a>
                <a href="<?= $this->escape(BASE_URL) ?>/logout"><i class="bi bi-box-arrow-right"></i></a>
            </nav>
        </div>
    </header>

    <main class="container dashboard-main">
        <section class="dashboard-welcome">
            <div><p>STUDENT DASHBOARD</p><h1>Welcome, <?= $this->escape($user['name']) ?></h1></div>
            <a class="btn btn-primary" href="<?= $this->escape(BASE_URL) ?>/uploads/create"><i class="bi bi-cloud-arrow-up me-1"></i>Upload resource</a>
        </section>

        <section class="dashboard-metrics">
            <article><i class="bi bi-cloud-arrow-up"></i><span>My uploads</span><strong><?= (int) $summary['uploads'] ?></strong></article>
            <article><i class="bi bi-bookmark"></i><span>Saved</span><strong><?= (int) $summary['bookmarks'] ?></strong></article>
            <article><i class="bi bi-download"></i><span>Downloads</span><strong><?= (int) $summary['downloads'] ?></strong></article>
            <article><i class="bi bi-star"></i><span>Reviews</span><strong><?= (int) $summary['reviews'] ?></strong></article>
        </section>

        <section class="dashboard-grid">
            <article class="dashboard-panel">
                <header><h2>Recommended resources</h2><a href="<?= $this->escape(BASE_URL) ?>/resources">Browse library</a></header>
                <?php if ($recommendations): ?>
                    <div class="dashboard-list">
                        <?php foreach ($recommendations as $resource): ?>
                            <a href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $resource['id'] ?>">
                                <span class="list-icon"><i class="bi bi-file-earmark-text"></i></span>
                                <span><strong><?= $this->escape($resource['title']) ?></strong><small><?= $this->escape($resource['subject_name'] ?: 'Unspecified subject') ?></small></span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?><p class="dashboard-empty">No recommendations yet.</p><?php endif; ?>
            </article>

            <article class="dashboard-panel">
                <header><h2>Recently uploaded</h2><a href="<?= $this->escape(BASE_URL) ?>/uploads">View all</a></header>
                <?php if ($recentUploads): ?>
                    <div class="dashboard-list">
                        <?php foreach ($recentUploads as $resource): ?>
                            <a href="<?= $this->escape(BASE_URL) ?>/resources/analysis?id=<?= (int) $resource['id'] ?>">
                                <span class="list-icon"><i class="bi bi-clock-history"></i></span>
                                <span><strong><?= $this->escape($resource['title']) ?></strong><small><?= $this->escape(str_replace('_', ' ', $resource['verification_status'])) ?></small></span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?><p class="dashboard-empty">You have not uploaded any resources.</p><?php endif; ?>
            </article>

            <article class="dashboard-panel">
                <header><h2>Saved materials</h2><a href="<?= $this->escape(BASE_URL) ?>/bookmarks">View all</a></header>
                <?php if ($savedResources): ?>
                    <div class="dashboard-list">
                        <?php foreach ($savedResources as $resource): ?>
                            <a href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $resource['id'] ?>">
                                <span class="list-icon"><i class="bi bi-bookmark"></i></span>
                                <span><strong><?= $this->escape($resource['title']) ?></strong><small><?= $this->escape($resource['subject_name'] ?: 'Unspecified subject') ?></small></span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?><p class="dashboard-empty">No saved materials yet.</p><?php endif; ?>
            </article>

            <article class="dashboard-panel">
                <header><h2>Download history</h2><a href="<?= $this->escape(BASE_URL) ?>/downloads">View all</a></header>
                <?php if ($recentDownloads): ?>
                    <div class="dashboard-list">
                        <?php foreach ($recentDownloads as $download): ?>
                            <a href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $download['id'] ?>">
                                <span class="list-icon"><i class="bi bi-download"></i></span>
                                <span><strong><?= $this->escape($download['title']) ?></strong><small><?= $this->escape($download['downloaded_at']) ?></small></span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?><p class="dashboard-empty">No downloads yet.</p><?php endif; ?>
            </article>

            <article class="dashboard-panel dashboard-panel-wide">
                <header><h2>Popular subjects</h2></header>
                <div class="subject-links">
                    <?php foreach ($popularSubjects as $subject): ?><a href="<?= $this->escape(BASE_URL) ?>/resources?subject=<?= urlencode($subject['name']) ?>"><?= $this->escape($subject['name']) ?><span><?= (int) $subject['resource_count'] ?></span></a><?php endforeach; ?>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
