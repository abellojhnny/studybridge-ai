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
            <div><p class="resource-kicker">MY MATERIALS</p><h1>My uploads</h1></div>
            <a class="btn btn-primary" href="<?= $this->escape(BASE_URL) ?>/uploads/create"><i class="bi bi-cloud-arrow-up me-1"></i>Upload resource</a>
        </header>

        <?php if ($resources === []): ?>
            <section class="empty-state"><i class="bi bi-inbox"></i><h2>No uploads yet</h2><p>Share your first learning material.</p></section>
        <?php else: ?>
            <div class="management-table">
                <table>
                    <thead><tr><th>Resource</th><th>Status</th><th>Verification</th><th>Downloads</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($resources as $resource): ?>
                        <tr>
                            <td><strong><?= $this->escape($resource['title']) ?></strong><span><?= $this->escape($resource['subject_name'] ?: 'Unspecified subject') ?></span></td>
                            <td><span class="status-label"><?= $this->escape(str_replace('_', ' ', $resource['publication_status'])) ?></span></td>
                            <td><span class="verification status-<?= strtolower(str_replace('_', '-', $resource['verification_status'])) ?>"><?= $this->escape(str_replace('_', ' ', $resource['verification_status'])) ?></span></td>
                            <td><?= (int) $resource['download_count'] ?></td>
                            <td class="table-actions">
                                <a class="icon-action" href="<?= $this->escape(BASE_URL) ?>/resources/analysis?id=<?= (int) $resource['id'] ?>" title="View analysis"><i class="bi bi-stars"></i></a>
                                <a class="icon-action" href="<?= $this->escape(BASE_URL) ?>/resources/edit?id=<?= (int) $resource['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="post" action="<?= $this->escape(BASE_URL) ?>/resources/delete" onsubmit="return confirm('Delete this resource permanently?')">
                                    <input type="hidden" name="csrf_token" value="<?= $this->escape($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="id" value="<?= (int) $resource['id'] ?>">
                                    <button class="icon-action danger" type="submit" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
