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
                <p class="auth-kicker">SECURE ACCOUNT</p>
                <h1>Choose a new password.</h1>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-form-wrap">
                <p class="auth-kicker">PASSWORD RESET</p>
                <h2>Set new password</h2>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert"><?= $this->escape($error) ?></div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success" role="alert"><?= $this->escape($success) ?></div>
                    <a class="btn btn-primary auth-submit" href="<?= $this->escape(BASE_URL) ?>/login">Sign in</a>
                <?php elseif (!empty($token)): ?>
                    <form method="post" action="<?= $this->escape(BASE_URL) ?>/reset-password?token=<?= urlencode($token) ?>">
                        <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                        <input type="hidden" name="token" value="<?= $this->escape($token) ?>">
                        <div class="mb-3">
                            <label class="form-label" for="password">New password</label>
                            <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                        </div>
                        <button class="btn btn-primary auth-submit" type="submit">Update password</button>
                    </form>
                <?php endif; ?>

                <p class="auth-switch"><a href="<?= $this->escape(BASE_URL) ?>/login">Back to sign in</a></p>
            </div>
        </section>
    </main>
</body>
</html>
