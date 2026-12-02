<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $this->escape(BASE_URL) ?>/assets/css/app.css" rel="stylesheet">
</head>
<body>
    <main class="container py-5">
        <section class="foundation-panel mx-auto">
            <div class="brand-mark" aria-hidden="true">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
            <p class="foundation-kicker">STUDYBRIDGE AI</p>
            <h1>Application foundation ready</h1>
            <p class="text-secondary mb-4">
                Phase 1 has the MVC core, PDO configuration, router, session, CSRF helper,
                front controller, and public routing layer in place.
            </p>
            <div class="status-list">
                <span><i class="bi bi-check-circle-fill"></i> MVC core</span>
                <span><i class="bi bi-check-circle-fill"></i> Front controller</span>
                <span><i class="bi bi-check-circle-fill"></i> Session security</span>
                <span><i class="bi bi-check-circle-fill"></i> CSRF foundation</span>
            </div>
        </section>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
