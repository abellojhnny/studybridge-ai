<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($pageTitle) ?> | Learning resources across schools</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $this->escape(BASE_URL) ?>/assets/css/app.css" rel="stylesheet">
</head>
<body class="public-home">
    <header class="site-header">
        <nav class="navbar navbar-expand-lg" aria-label="Primary navigation">
            <div class="container">
                <a class="navbar-brand site-brand" href="<?= $this->escape(BASE_URL) ?>/">
                    <span class="brand-icon"><i class="bi bi-journal-bookmark-fill"></i></span>
                    <span>STUDYBRIDGE <strong>AI</strong></span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavigation" aria-controls="publicNavigation" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>
                <div class="collapse navbar-collapse" id="publicNavigation">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item"><a class="nav-link active" href="<?= $this->escape(BASE_URL) ?>/">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $this->escape(BASE_URL) ?>/resources">Browse resources</a></li>
                        <li class="nav-item"><a class="nav-link" href="#how-it-works">How it works</a></li>
                        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    </ul>
                    <div class="header-actions">
                        <?php if (!empty($user)): ?>
                            <a class="btn btn-outline-primary" href="<?= $this->escape(BASE_URL) ?>/dashboard">Dashboard</a>
                            <a class="btn btn-primary" href="<?= $this->escape(BASE_URL) ?>/uploads/create"><i class="bi bi-plus-lg me-1"></i>Upload</a>
                        <?php else: ?>
                            <a class="btn btn-link text-decoration-none" href="<?= $this->escape(BASE_URL) ?>/login">Sign in</a>
                            <a class="btn btn-primary" href="<?= $this->escape(BASE_URL) ?>/register">Create account</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <p class="eyebrow"><span></span> LEARNING ACROSS SCHOOLS</p>
                        <h1>Find learning resources worth sharing.</h1>
                        <p class="hero-copy">Discover, verify, and share educational materials with students and teachers across schools, colleges, and universities.</p>
                        <form class="hero-search" method="get" action="<?= $this->escape(BASE_URL) ?>/resources">
                            <i class="bi bi-search"></i>
                            <input class="form-control" type="search" name="q" placeholder="Search subjects, courses, or topics" aria-label="Search learning resources">
                            <button class="btn btn-primary" type="submit">Search resources</button>
                        </form>
                        <div class="hero-meta">
                            <span><i class="bi bi-check-circle-fill"></i> Reviewed materials</span>
                            <span><i class="bi bi-shield-check"></i> Secure downloads</span>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="hero-panel">
                            <div class="panel-heading">
                                <div>
                                    <p>Community library</p>
                                    <strong>Learning network</strong>
                                </div>
                                <span class="live-badge"><span></span> Active</span>
                            </div>
                            <div class="network-grid">
                                <div><i class="bi bi-mortarboard"></i><strong><?= count($subjects) ?></strong><span>Subjects</span></div>
                                <div><i class="bi bi-buildings"></i><strong><?= count($schools) ?></strong><span>Schools</span></div>
                                <div><i class="bi bi-journal-text"></i><strong><?= count($recentResources) ?></strong><span>Recent</span></div>
                                <div><i class="bi bi-download"></i><strong><?= count($popularResources) ?></strong><span>Popular</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php if ($subjects || $courses || $categories): ?>
        <section class="category-section" aria-labelledby="category-heading">
            <div class="container">
                <div class="section-heading">
                    <div><p class="section-kicker">EXPLORE BY CATEGORY</p><h2 id="category-heading">Find the right material</h2></div>
                    <a href="<?= $this->escape(BASE_URL) ?>/resources">View full library <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="category-grid">
                    <?php $icons = ['bi-calculator', 'bi-book', 'bi-laptop', 'bi-graph-up', 'bi-mortarboard', 'bi-journal-richtext']; ?>
                    <?php foreach (array_slice($subjects, 0, 6) as $index => $subject): ?>
                        <a class="category-card" href="<?= $this->escape(BASE_URL) ?>/resources?subject=<?= urlencode($subject['name']) ?>">
                            <span class="category-icon"><i class="bi <?= $icons[$index % count($icons)] ?>"></i></span>
                            <span><strong><?= $this->escape($subject['name']) ?></strong><small>Browse resources</small></span>
                            <i class="bi bi-chevron-right category-arrow"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <section class="resource-section" aria-labelledby="recent-heading">
            <div class="container">
                <div class="section-heading">
                    <div><p class="section-kicker">NEWLY ADDED</p><h2 id="recent-heading">Recently uploaded</h2></div>
                    <a href="<?= $this->escape(BASE_URL) ?>/resources?sort=most_recent">View all <i class="bi bi-arrow-right"></i></a>
                </div>
                <?php if ($recentResources === []): ?>
                    <div class="empty-library"><i class="bi bi-journals"></i><h3>No published resources yet</h3><p>Approved learning materials will appear here.</p></div>
                <?php else: ?>
                    <div class="resource-grid">
                        <?php foreach ($recentResources as $resource): ?>
                            <article class="resource-card">
                                <div class="resource-card-head">
                                    <span class="file-badge"><i class="bi bi-file-earmark-text"></i><?= $this->escape(strtoupper($resource['resource_type'])) ?></span>
                                    <span class="status-badge"><?= $this->escape(str_replace('_', ' ', $resource['verification_status'])) ?></span>
                                </div>
                                <h3><a href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $resource['id'] ?>"><?= $this->escape($resource['title']) ?></a></h3>
                                <p><?= $this->escape(mb_substr((string) ($resource['description'] ?: 'Learning material shared with the community.'), 0, 110)) ?></p>
                                <dl>
                                    <div><dt>Subject</dt><dd><?= $this->escape($resource['subject_name'] ?: 'Unspecified') ?></dd></div>
                                    <div><dt>School</dt><dd><?= $this->escape($resource['school_name'] ?: 'Community') ?></dd></div>
                                </dl>
                                <footer>
                                    <span><i class="bi bi-download"></i><?= (int) $resource['download_count'] ?> downloads</span>
                                    <?php if (!empty($user)): ?>
                                        <a href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $resource['id'] ?>">View</a>
                                    <?php else: ?>
                                        <button type="button" class="card-link" data-download-modal data-resource="<?= (int) $resource['id'] ?>">View</button>
                                    <?php endif; ?>
                                </footer>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <?php if ($popularResources): ?>
        <section class="popular-section" aria-labelledby="popular-heading">
            <div class="container">
                <div class="section-heading">
                    <div><p class="section-kicker">COMMUNITY FAVORITES</p><h2 id="popular-heading">Popular learning materials</h2></div>
                    <a href="<?= $this->escape(BASE_URL) ?>/resources?sort=most_downloaded">Most downloaded <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="popular-list">
                    <?php foreach ($popularResources as $index => $resource): ?>
                        <a class="popular-item" href="<?= $this->escape(BASE_URL) ?>/resources/show?id=<?= (int) $resource['id'] ?>">
                            <span class="popular-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <span class="popular-body"><strong><?= $this->escape($resource['title']) ?></strong><small><?= $this->escape($resource['subject_name'] ?: 'General') ?> · <?= (int) $resource['download_count'] ?> downloads</small></span>
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <section class="how-section" id="how-it-works">
            <div class="container">
                <div class="section-heading centered">
                    <div><p class="section-kicker">HOW IT WORKS</p><h2>From searching to learning</h2></div>
                </div>
                <div class="steps-grid">
                    <article><span>01</span><i class="bi bi-search"></i><h3>Discover</h3><p>Search and filter verified learning materials by subject, course, or school.</p></article>
                    <article><span>02</span><i class="bi bi-person-plus"></i><h3>Create your account</h3><p>Join for free to download, save, review, and share resources.</p></article>
                    <article><span>03</span><i class="bi bi-cloud-arrow-up"></i><h3>Share knowledge</h3><p>Upload useful materials for document review and community moderation.</p></article>
                </div>
            </div>
        </section>

        <section class="about-section" id="about">
            <div class="container">
                <div class="about-panel">
                    <div><p class="section-kicker">ABOUT STUDYBRIDGE AI</p><h2>Knowledge becomes stronger when it moves between schools.</h2></div>
                    <p>StudyBridge AI helps students and teachers discover approved resources across institutions while keeping uploads, downloads, and moderation secure.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-main">
                <div><a class="navbar-brand site-brand" href="<?= $this->escape(BASE_URL) ?>/"><span class="brand-icon"><i class="bi bi-journal-bookmark-fill"></i></span><span>STUDYBRIDGE <strong>AI</strong></span></a><p>Shared knowledge. Safer learning.</p></div>
                <nav aria-label="Footer navigation"><a href="<?= $this->escape(BASE_URL) ?>/resources">Library</a><a href="#how-it-works">Help</a><a href="#">Privacy</a><a href="#">Terms</a></nav>
            </div>
            <div class="footer-bottom"><span>&copy; <?= date('Y') ?> StudyBridge AI</span><span>Built for cross-school learning</span></div>
        </div>
    </footer>

    <div class="modal fade" id="accountRequiredModal" tabindex="-1" aria-labelledby="accountRequiredTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body px-4 pb-4 text-center">
                    <span class="modal-icon"><i class="bi bi-person-lock"></i></span>
                    <h2 id="accountRequiredTitle">Create your free account</h2>
                    <p>Create your free account to download learning resources and access the STUDYBRIDGE AI community.</p>
                    <div class="modal-actions"><a class="btn btn-primary" href="<?= $this->escape(BASE_URL) ?>/login">Login</a><a class="btn btn-outline-primary" href="<?= $this->escape(BASE_URL) ?>/register">Register</a></div>
                    <button type="button" class="btn btn-link text-secondary mt-2" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $this->escape(BASE_URL) ?>/assets/js/home.js"></script>
</body>
</html>
