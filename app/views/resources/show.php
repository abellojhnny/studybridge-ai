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
                            <a class="btn btn-primary mb-2" href="<?= $this->escape(BASE_URL) ?>/resources/download?id=<?= (int) $resource['id'] ?>"><i class="bi bi-download me-1"></i>Download</a>
                            <form method="post" action="<?= $this->escape(BASE_URL) ?>/resources/bookmark">
                                <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                                <input type="hidden" name="resource_id" value="<?= (int) $resource['id'] ?>">
                                <button class="btn btn-outline-primary" type="submit"><i class="bi <?= $bookmarked ? 'bi-bookmark-fill' : 'bi-bookmark' ?> me-1"></i><?= $bookmarked ? 'Saved' : 'Save resource' ?></button>
                            </form>
                        <?php else: ?>
                            <a class="btn btn-primary" href="<?= $this->escape(BASE_URL) ?>/login">Sign in to download</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <p>File unavailable</p>
                    <?php endif; ?>
                </aside>
            </div>

            <section class="review-section">
                <header><div><p class="resource-kicker">COMMUNITY FEEDBACK</p><h2>Ratings and reviews</h2></div></header>

                <?php if (!empty($user)): ?>
                    <form class="review-form" method="post" action="<?= $this->escape(BASE_URL) ?>/resources/review">
                        <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                        <input type="hidden" name="resource_id" value="<?= (int) $resource['id'] ?>">
                        <label class="form-label" for="rating">Rating</label>
                        <select class="form-select" id="rating" name="rating" required>
                            <?php for ($rating = 5; $rating >= 1; $rating--): ?>
                                <option value="<?= $rating ?>" <?= (int) ($userReview['rating'] ?? 0) === $rating ? 'selected' : '' ?>><?= $rating ?> star<?= $rating === 1 ? '' : 's' ?></option>
                            <?php endfor; ?>
                        </select>
                        <label class="form-label mt-3" for="comment">Review</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3" maxlength="2000" placeholder="Share your experience with this resource."><?= $this->escape($userReview['comment'] ?? '') ?></textarea>
                        <button class="btn btn-primary mt-3" type="submit">Save review</button>
                    </form>
                    <?php if ($userReview): ?>
                        <form class="mt-2" method="post" action="<?= $this->escape(BASE_URL) ?>/resources/review/delete" onsubmit="return confirm('Remove your review?')">
                            <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                            <input type="hidden" name="resource_id" value="<?= (int) $resource['id'] ?>">
                            <button class="btn btn-link text-danger p-0" type="submit">Remove my review</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <p><a href="<?= $this->escape(BASE_URL) ?>/login">Sign in</a> to rate and review this resource.</p>
                <?php endif; ?>

                <div class="review-list">
                    <?php if ($reviews): ?>
                        <?php foreach ($reviews as $review): ?>
                            <article>
                                <strong><?= $this->escape(trim($review['first_name'] . ' ' . $review['last_name'])) ?></strong>
                                <span><?= str_repeat('★', (int) $review['rating']) ?><span class="text-secondary"><?= str_repeat('☆', 5 - (int) $review['rating']) ?></span></span>
                                <?php if ($review['comment'] !== null && $review['comment'] !== ''): ?><p><?= nl2br($this->escape($review['comment'])) ?></p><?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-secondary">No reviews yet.</p>
                    <?php endif; ?>
                </div>
            </section>

            <?php if (!empty($user)): ?>
                <section class="report-section">
                    <header><div><p class="resource-kicker">CONTENT SAFETY</p><h2>Report this resource</h2></div></header>
                    <form class="report-form" method="post" action="<?= $this->escape(BASE_URL) ?>/resources/report">
                        <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                        <input type="hidden" name="resource_id" value="<?= (int) $resource['id'] ?>">
                        <label class="form-label" for="report-category">Reason</label>
                        <select class="form-select" id="report-category" name="category" required>
                            <option value="">Select a reason</option>
                            <option value="copyright">Copyright infringement</option>
                            <option value="unauthorized_sharing">Unauthorized sharing</option>
                            <option value="incorrect_information">Incorrect lesson information</option>
                            <option value="inappropriate">Inappropriate content</option>
                            <option value="malware">Malware or suspicious file</option>
                            <option value="spam">Spam</option>
                            <option value="misleading_title">Misleading resource title</option>
                        </select>
                        <label class="form-label mt-3" for="report-description">Details</label>
                        <textarea class="form-control" id="report-description" name="description" rows="3" maxlength="2000" placeholder="Explain what should be reviewed."></textarea>
                        <button class="btn btn-outline-danger mt-3" type="submit"><i class="bi bi-flag me-1"></i>Submit report</button>
                    </form>
                </section>
            <?php endif; ?>
        </article>
    </main>
</body>
</html>
