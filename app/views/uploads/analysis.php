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
        <a class="back-link" href="<?= $this->escape(BASE_URL) ?>/uploads"><i class="bi bi-arrow-left"></i>My uploads</a>

        <article class="resource-detail">
            <header>
                <div>
                    <p class="resource-kicker">DOCUMENT VERIFICATION</p>
                    <h1><?= $this->escape($resource['title']) ?></h1>
                </div>
                <?php $status = $latest['status'] ?? 'NOT_ANALYZED'; ?>
                <span class="verification status-<?= strtolower(str_replace('_', '-', $status)) ?>"><?= $this->escape(str_replace('_', ' ', $status)) ?></span>
            </header>

            <div class="analysis-layout">
                <?php if ($latest): ?>
                    <section>
                        <div class="analysis-mode">
                            <?php if ($latest['analyzer_mode'] === 'external_ai'): ?>
                                <i class="bi bi-stars"></i> External AI analysis
                            <?php elseif ($latest['analyzer_mode'] === 'basic_fallback'): ?>
                                <i class="bi bi-search"></i> Basic keyword fallback - not AI
                            <?php else: ?>
                                <i class="bi bi-person-check"></i> Manual verification
                            <?php endif; ?>
                        </div>

                        <h2>Detected document details</h2>
                        <dl class="metadata-grid">
                            <div><dt>Detected title</dt><dd><?= $this->escape($latest['detected_title'] ?: 'Not detected') ?></dd></div>
                            <div><dt>Detected subject</dt><dd><?= $this->escape($latest['detected_subject'] ?: 'Not detected') ?></dd></div>
                            <div><dt>Detected course</dt><dd><?= $this->escape($latest['detected_course'] ?: 'Not detected') ?></dd></div>
                            <div><dt>Confidence</dt><dd><?= $latest['confidence_score'] !== null ? $this->escape(number_format((float) $latest['confidence_score'], 1)) . '%' : 'Unavailable' ?></dd></div>
                        </dl>

                        <h2 class="mt-4">Detected topics</h2>
                        <?php $topics = json_decode((string) $latest['detected_topics'], true) ?: []; ?>
                        <?php if ($topics): ?>
                            <div class="topic-list"><?php foreach ($topics as $topic): ?><span><?= $this->escape(is_string($topic) ? $topic : json_encode($topic)) ?></span><?php endforeach; ?></div>
                        <?php else: ?>
                            <p class="text-secondary">No topics detected.</p>
                        <?php endif; ?>

                        <h2 class="mt-4">Explanation</h2>
                        <p><?= $this->escape($latest['explanation'] ?: 'No explanation was generated.') ?></p>

                        <div class="analysis-notice">
                            <i class="bi bi-shield-check"></i>
                            <p>Verification is a recommendation, not proof of factual accuracy or copyright ownership.</p>
                        </div>

                        <form method="post" action="<?= $this->escape(BASE_URL) ?>/resources/analysis/retry">
                            <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                            <input type="hidden" name="id" value="<?= (int) $resource['id'] ?>">
                            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-arrow-clockwise me-1"></i>Retry analysis</button>
                        </form>
                    </section>

                    <aside>
                        <h2>Verification history</h2>
                        <?php if ($history): ?>
                            <ol class="history-list">
                                <?php foreach ($history as $attempt): ?>
                                    <li>
                                        <span><?= $this->escape(str_replace('_', ' ', $attempt['new_status'])) ?></span>
                                        <time><?= $this->escape($attempt['created_at']) ?></time>
                                        <p><?= $this->escape($attempt['notes'] ?: 'Verification updated.') ?></p>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        <?php else: ?>
                            <p class="text-secondary">No previous attempts.</p>
                        <?php endif; ?>
                    </aside>
                <?php else: ?>
                    <section>
                        <div class="analysis-notice"><i class="bi bi-hourglass-split"></i><p>No analysis has been recorded. Retrying will process the uploaded document.</p></div>
                        <form method="post" action="<?= $this->escape(BASE_URL) ?>/resources/analysis/retry">
                            <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                            <input type="hidden" name="id" value="<?= (int) $resource['id'] ?>">
                            <button class="btn btn-primary" type="submit">Run analysis</button>
                        </form>
                    </section>
                <?php endif; ?>
            </div>
        </article>
    </main>
</body>
</html>
