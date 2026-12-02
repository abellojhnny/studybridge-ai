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
        <div class="upload-layout">
            <header><p class="resource-kicker">MANAGE RESOURCE</p><h1>Edit resource</h1></header>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $error): ?><li><?= $this->escape($error) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>

            <form class="resource-form" method="post" action="<?= $this->escape(BASE_URL) ?>/resources/edit?id=<?= (int) $resource['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                <section>
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label" for="title">Resource title</label><input class="form-control" id="title" name="title" value="<?= $this->escape($resource['title']) ?>" required></div>
                        <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="5" required><?= $this->escape($resource['description'] ?? '') ?></textarea></div>
                        <div class="col-md-6"><label class="form-label" for="subject_id">Subject</label><select class="form-select" id="subject_id" name="subject_id"><option value="0">Select subject</option><?php foreach ($subjects as $subject): ?><option value="<?= (int) $subject['id'] ?>" <?= (int) $resource['subject_id'] === (int) $subject['id'] ? 'selected' : '' ?>><?= $this->escape($subject['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label class="form-label" for="course_id">Course</label><select class="form-select" id="course_id" name="course_id"><option value="0">General / unspecified</option><?php foreach ($courses as $course): ?><option value="<?= (int) $course['id'] ?>" <?= (int) $resource['course_id'] === (int) $course['id'] ? 'selected' : '' ?>><?= $this->escape($course['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label class="form-label" for="topic">Topic</label><input class="form-control" id="topic" name="topic" value="<?= $this->escape($resource['topic'] ?? '') ?>"></div>
                        <div class="col-md-6"><label class="form-label" for="school_id">School</label><select class="form-select" id="school_id" name="school_id"><option value="0">Unspecified</option><?php foreach ($schools as $school): ?><option value="<?= (int) $school['id'] ?>" <?= (int) $resource['school_id'] === (int) $school['id'] ? 'selected' : '' ?>><?= $this->escape($school['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4"><label class="form-label" for="education_level">Education level</label><input class="form-control" id="education_level" name="education_level" value="<?= $this->escape($resource['education_level'] ?? '') ?>"></div>
                        <div class="col-md-4"><label class="form-label" for="academic_year">Academic year</label><input class="form-control" id="academic_year" name="academic_year" value="<?= $this->escape($resource['academic_year'] ?? '') ?>"></div>
                        <div class="col-md-4"><label class="form-label" for="language">Language</label><input class="form-control" id="language" name="language" value="<?= $this->escape($resource['language'] ?? 'English') ?>"></div>
                        <input type="hidden" name="resource_type" value="<?= $this->escape($resource['resource_type'] ?? 'document') ?>">
                    </div>
                </section>
                <button class="btn btn-primary resource-submit" type="submit">Save changes</button>
            </form>
        </div>
    </main>
</body>
</html>
