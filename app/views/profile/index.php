<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($pageTitle) ?> | <?= $this->escape(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $this->escape(BASE_URL) ?>/assets/css/profile.css" rel="stylesheet">
</head>
<body class="profile-page">
    <main class="container py-4 py-lg-5">
        <a class="back-link" href="<?= $this->escape(BASE_URL) ?>/dashboard"><i class="bi bi-arrow-left"></i>Dashboard</a>
        <section class="profile-layout">
            <header>
                <p class="profile-kicker">ACCOUNT SETTINGS</p>
                <h1>Profile</h1>
            </header>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $error): ?><li><?= $this->escape($error) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" action="<?= $this->escape(BASE_URL) ?>/profile" class="profile-form">
                <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">

                <aside class="avatar-panel">
                    <?php if (!empty($old['profile_picture'] ?? $user['profile_picture'] ?? '')): ?>
                        <img src="<?= $this->escape(BASE_URL) ?>/profile/picture" alt="Profile picture">
                    <?php else: ?>
                        <div class="avatar-placeholder"><i class="bi bi-person"></i></div>
                    <?php endif; ?>
                    <label for="profile_picture">Change profile picture</label>
                    <input id="profile_picture" name="profile_picture" type="file" accept="image/jpeg,image/png,image/webp">
                    <small>JPG, PNG, or WebP - 2 MB maximum</small>
                </aside>

                <div class="profile-fields">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="first_name">First name</label>
                            <input class="form-control" id="first_name" name="first_name" value="<?= $this->escape($old['first_name'] ?? $user['first_name']) ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="last_name">Last name</label>
                            <input class="form-control" id="last_name" name="last_name" value="<?= $this->escape($old['last_name'] ?? $user['last_name']) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="email">Email address</label>
                            <input class="form-control" id="email" value="<?= $this->escape($user['email']) ?>" disabled>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="school_id">School</label>
                            <select class="form-select" id="school_id" name="school_id">
                                <option value="0">No school selected</option>
                                <?php foreach ($schools as $school): ?>
                                    <option value="<?= (int) $school['id'] ?>" <?= (int) ($old['school_id'] ?? $user['school_id']) === (int) $school['id'] ? 'selected' : '' ?>><?= $this->escape($school['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="course_id">Course or program</label>
                            <select class="form-select" id="course_id" name="course_id">
                                <option value="0">No course selected</option>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?= (int) $course['id'] ?>" <?= (int) ($old['course_id'] ?? $user['course_id']) === (int) $course['id'] ? 'selected' : '' ?>><?= $this->escape($course['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="year_level">Year level</label>
                            <input class="form-control" id="year_level" name="year_level" value="<?= $this->escape($old['year_level'] ?? $user['year_level'] ?? '') ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="institution_name">Institution name</label>
                            <input class="form-control" id="institution_name" name="institution_name" value="<?= $this->escape($old['institution_name'] ?? $user['institution_name'] ?? '') ?>">
                        </div>
                    </div>
                    <button class="btn btn-primary profile-submit" type="submit">Save profile</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
