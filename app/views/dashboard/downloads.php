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
            <div><p class="resource-kicker">ACTIVITY</p><h1>Download history</h1></div>
            <a class="btn btn-outline-primary" href="<?= $this->escape(BASE_URL) ?>/resources">Browse library</a>
        </header>

        <?php if ($downloads === []): ?>
            <section class="empty-state"><i class="bi bi-clock-history"></i><h2>No downloads yet</h2><p>Downloaded materials will appear here.</p></section>
        <?php else: ?>
            <div class="management-table">
                <table>
                    <thead><tr><th>Resource</th><th>Subject</th><th>Downloaded</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($downloads as $download): ?>
                        <tr>
                            <td><strong><?= $this->escape($download['title']) ?></strong></td>
                            <td><?= $this->escape($download['subject_name'] ?: 'Unspecified') ?></td>
                            <td><?= $this->escape($download['downloaded_at']) ?></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $download['id'] ?>">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
