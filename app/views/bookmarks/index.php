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
        <header class="resource-header mb-4">
            <div><p class="resource-kicker">PERSONAL COLLECTION</p><h1>Saved resources</h1></div>
            <a class="btn btn-outline-primary" href="<?= $this->escape(BASE_URL) ?>/resources">Browse library</a>
        </header>

        <?php if ($resources === []): ?>
            <section class="empty-state"><i class="bi bi-bookmark"></i><h2>No saved resources</h2><p>Bookmark useful materials from the resource detail page.</p></section>
        <?php else: ?>
            <div class="resource-grid">
                <?php foreach ($resources as $resource): ?>
                    <article class="resource-card">
                        <div class="resource-card-top"><span class="resource-type"><i class="bi bi-file-earmark-text"></i><?= $this->escape(strtoupper($resource['resource_type'])) ?></span><span class="verification status-<?= strtolower(str_replace('_', '-', $resource['verification_status'])) ?>"><?= $this->escape(str_replace('_', ' ', $resource['verification_status'])) ?></span></div>
                        <h2><a href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $resource['id'] ?>"><?= $this->escape($resource['title']) ?></a></h2>
                        <p><?= $this->escape(mb_substr((string) ($resource['description'] ?? ''), 0, 120)) ?></p>
                        <footer><span><i class="bi bi-bookmark-fill"></i>Saved <?= $this->escape($resource['bookmarked_at']) ?></span><a href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $resource['id'] ?>">Open</a></footer>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
