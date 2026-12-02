<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($pageTitle) ?> | <?= $this->escape(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $this->escape(BASE_URL) ?>/assets/css/auth.css" rel="stylesheet">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-brand" aria-label="StudyBridge AI">
            <a class="brand-link" href="<?= $this->escape(BASE_URL) ?>/">
                <span class="brand-mark"><i class="bi bi-journal-bookmark-fill"></i></span>
                <span><?= $this->escape(APP_NAME) ?></span>
            </a>
            <div class="auth-brand-copy">
                <p class="auth-kicker">LEARNING ACROSS SCHOOLS</p>
                <h1>Find resources worth studying.</h1>
                <p>Search, share, and verify educational materials from learners and institutions.</p>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-form-wrap">
                <p class="auth-kicker">WELCOME BACK</p>
                <h2>Sign in</h2>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert"><?= $this->escape($error) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= $this->escape(BASE_URL) ?>/login" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">

                    <div class="mb-3">
                        <label class="form-label" for="email">Email address</label>
                        <input class="form-control" id="email" name="email" type="email" autocomplete="email" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                    </div>

                    <div class="d-flex justify-content-end mb-4">
                        <a class="text-link" href="<?= $this->escape(BASE_URL) ?>/forgot-password">Forgot password?</a>
                    </div>

                    <button class="btn btn-primary auth-submit" type="submit">Sign in</button>
                </form>

                <p class="auth-switch">New to StudyBridge? <a href="<?= $this->escape(BASE_URL) ?>/register">Create an account</a></p>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
