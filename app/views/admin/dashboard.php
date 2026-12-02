<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($pageTitle) ?> | <?= $this->escape(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $this->escape(BASE_URL) ?>/assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-page">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="<?= $this->escape(BASE_URL) ?>/admin"><i class="bi bi-journal-bookmark-fill"></i><span><?= $this->escape(APP_NAME) ?></span></a>
            <nav>
                <a class="active" href="<?= $this->escape(BASE_URL) ?>/admin"><i class="bi bi-grid"></i>Overview</a>
                <a href="<?= $this->escape(BASE_URL) ?>/admin/users"><i class="bi bi-person-lines-fill"></i>Users</a>
                <a href="<?= $this->escape(BASE_URL) ?>/admin/resources"><i class="bi bi-files"></i>Resources</a>
                <a href="<?= $this->escape(BASE_URL) ?>/admin/reports"><i class="bi bi-flag"></i>Reports</a>
                <a href="<?= $this->escape(BASE_URL) ?>/admin/organizations"><i class="bi bi-building"></i>Organizations</a>
            </nav>
            <a class="admin-logout" href="<?= $this->escape(BASE_URL) ?>/logout"><i class="bi bi-box-arrow-right"></i>Logout</a>
        </aside>

        <main class="admin-main">
            <header class="admin-header"><div><p>ADMINISTRATION</p><h1>System overview</h1></div><a class="btn btn-outline-primary" href="<?= $this->escape(BASE_URL) ?>/resources">View library</a></header>

            <section class="metric-grid">
                <?php
                $cards = [
                    ['users','Users','person'],['resources','Resources','files'],['downloads','Downloads','download'],
                    ['pending_reviews','Pending reviews','hourglass'],['ai_matches','AI matches','check2-circle'],
                    ['ai_mismatches','AI mismatches','exclamation-diamond'],['open_reports','Open reports','flag'],
                ];
                foreach ($cards as [$key,$label,$icon]): ?>
                    <article><i class="bi bi-<?= $icon ?>"></i><span><?= $this->escape($label) ?></span><strong><?= (int) $metrics[$key] ?></strong></article>
                <?php endforeach; ?>
            </section>

            <section class="admin-grid">
                <article class="admin-panel">
                    <header><h2>Popular subjects</h2></header>
                    <div class="subject-bars">
                        <?php foreach ($metrics['popular_subjects'] as $subject): ?>
                            <?php $count = (int) $subject['resource_count']; ?>
                            <div><span><?= $this->escape($subject['name']) ?></span><strong><?= $count ?></strong><div class="bar"><i style="width: <?= $count > 0 ? min(100, max(8, $count * 15)) : 0 ?>%"></i></div></div>
                        <?php endforeach; ?>
                    </div>
                </article>

                <article class="admin-panel">
                    <header><h2>Recent uploads</h2></header>
                    <div class="table-wrap">
                        <table><thead><tr><th>Resource</th><th>Uploader</th><th>Status</th></tr></thead><tbody>
                        <?php foreach ($metrics['recent_uploads'] as $resource): ?><tr>
                            <td><strong><?= $this->escape($resource['title']) ?></strong><span><?= $this->escape($resource['created_at']) ?></span></td>
                            <td><?= $this->escape(trim($resource['first_name'] . ' ' . $resource['last_name'])) ?></td>
                            <td><span class="status-label status-<?= strtolower(str_replace('_','-', $resource['publication_status'])) ?>"><?= $this->escape(str_replace('_',' ', $resource['publication_status'])) ?></span></td>
                        </tr><?php endforeach; ?>
                        </tbody></table>
                    </div>
                </article>

                <article class="admin-panel admin-panel-wide">
                    <header><h2>Recent activity</h2></header>
                    <?php if ($metrics['recent_activities'] === []): ?><p class="text-secondary p-3">No administrative activity recorded.</p>
                    <?php else: ?><ol class="activity-list"><?php foreach ($metrics['recent_activities'] as $activity): ?><li><i class="bi bi-circle-fill"></i><div><strong><?= $this->escape(str_replace('_',' ', $activity['action'])) ?></strong><span><?= $this->escape($activity['created_at']) ?> - <?= $this->escape(trim(($activity['first_name'] ?? '') . ' ' . ($activity['last_name'] ?? ''))) ?></span></div></li><?php endforeach; ?></ol><?php endif; ?>
                </article>
            </section>
        </main>
    </div>
</body>
</html>
