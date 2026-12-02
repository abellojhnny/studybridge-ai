<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($pageTitle) ?> | <?= $this->escape(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <p class="text-primary fw-bold mb-1">STUDYBRIDGE AI</p>
                <h1 class="h3">Welcome, <?= $this->escape($user['name']) ?></h1>
                <p class="text-secondary">Account role: <?= $this->escape(ucfirst($user['role'])) ?></p>
                <a class="btn btn-outline-secondary" href="<?= $this->escape(BASE_URL) ?>/logout">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </main>
</body>
</html>
