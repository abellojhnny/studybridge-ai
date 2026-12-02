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
    <main class="auth-shell auth-shell-register">
        <section class="auth-brand">
            <a class="brand-link" href="<?= $this->escape(BASE_URL) ?>/">
                <span class="brand-mark"><i class="bi bi-journal-bookmark-fill"></i></span>
                <span><?= $this->escape(APP_NAME) ?></span>
            </a>
            <div class="auth-brand-copy">
                <p class="auth-kicker">SHARE YOUR LEARNING</p>
                <h1>Build a trusted learning network.</h1>
                <p>Create a student, educator, or organization account to begin sharing.</p>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-form-wrap auth-form-wide">
                <p class="auth-kicker">NEW ACCOUNT</p>
                <h2>Create your account</h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $this->escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form id="registerForm" method="post" action="<?= $this->escape(BASE_URL) ?>/register" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">

                    <fieldset>
                        <legend>Account type</legend>
                        <div class="role-grid">
                            <?php
                            $selectedRole = (string) ($old['role'] ?? 'student');
                            $roles = [
                                'student' => ['Student', 'bi-mortarboard'],
                                'teacher' => ['Teacher', 'bi-person-video3'],
                                'organization' => ['Organization', 'bi-building'],
                            ];
                            ?>
                            <?php foreach ($roles as $value => [$label, $icon]): ?>
                                <label class="role-option">
                                    <input type="radio" name="role" value="<?= $value ?>" <?= $selectedRole === $value ? 'checked' : '' ?>>
                                    <span><i class="bi <?= $icon ?>"></i><?= $label ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="first_name">First name</label>
                            <input class="form-control" id="first_name" name="first_name" value="<?= $this->escape($old['first_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="last_name">Last name</label>
                            <input class="form-control" id="last_name" name="last_name" value="<?= $this->escape($old['last_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="email">Email address</label>
                            <input class="form-control" id="email" name="email" type="email" autocomplete="email" value="<?= $this->escape($old['email'] ?? '') ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="password">Password</label>
                            <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required>
                            <div class="form-text">10+ characters with upper, lower, and numbers.</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="school_id">School</label>
                            <select class="form-select" id="school_id" name="school_id">
                                <option value="0">No school selected</option>
                                <?php foreach ($schools as $school): ?>
                                    <option value="<?= (int) $school['id'] ?>" <?= (int) ($old['school_id'] ?? 0) === (int) $school['id'] ? 'selected' : '' ?>><?= $this->escape($school['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="course_id">Course or program</label>
                            <select class="form-select" id="course_id" name="course_id">
                                <option value="0">No course selected</option>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?= (int) $course['id'] ?>" <?= (int) ($old['course_id'] ?? 0) === (int) $course['id'] ? 'selected' : '' ?>><?= $this->escape($course['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="year_level">Year level</label>
                            <input class="form-control" id="year_level" name="year_level" value="<?= $this->escape($old['year_level'] ?? '') ?>" placeholder="Optional">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="institution_name">Institution name</label>
                            <input class="form-control" id="institution_name" name="institution_name" value="<?= $this->escape($old['institution_name'] ?? '') ?>" placeholder="Flexible / outside list">
                        </div>
                    </div>

                    <button class="btn btn-primary auth-submit mt-4" type="submit">Create account</button>
                </form>

                <p class="auth-switch">Already have an account? <a href="<?= $this->escape(BASE_URL) ?>/login">Sign in</a></p>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $this->escape(BASE_URL) ?>/assets/js/auth.js"></script>
</body>
</html>
