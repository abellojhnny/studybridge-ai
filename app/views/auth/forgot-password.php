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
        <section class="auth-brand">
            <a class="brand-link" href="<?= $this->escape(BASE_URL) ?>/">
                <span class="brand-mark"><i class="bi bi-journal-bookmark-fill"></i></span>
                <span><?= $this->escape(APP_NAME) ?></span>
            </a>
            <div class="auth-brand-copy">
                <p class="auth-kicker">ACCOUNT RECOVERY</p>
                <h1>Regain secure access.</h1>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-form-wrap">
                <p class="auth-kicker">FORGOT PASSWORD</p>
                <h2>Reset your password</h2>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert"><?= $this->escape($error) ?></div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success" role="alert"><?= $this->escape($success) ?></div>
                <?php endif; ?>
                <?php if (!empty($developmentResetUrl)): ?>
                    <div class="alert alert-info" role="alert">
                        Development reset link: <a href="<?= $this->escape($developmentResetUrl) ?>">Open reset page</a>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= $this->escape(BASE_URL) ?>/forgot-password">
                    <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                    <div class="mb-4">
                        <label class="form-label" for="email">Email address</label>
                        <input class="form-control" id="email" name="email" type="email" autocomplete="email" required>
                    </div>
                    <button class="btn btn-primary auth-submit" type="submit">Request reset</button>
                </form>

                <p class="auth-switch"><a href="<?= $this->escape(BASE_URL) ?>/login">Back to sign in</a></p>
            </div>
        </section>
    </main>
</body>
</html>
