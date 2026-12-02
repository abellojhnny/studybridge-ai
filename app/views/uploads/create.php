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
            <header>
                <p class="resource-kicker">SHARE A MATERIAL</p>
                <h1>Upload learning resource</h1>
                <p>PDF, DOCX, or PPTX files up to 25 MB.</p>
            </header>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $error): ?><li><?= $this->escape($error) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>

            <form class="resource-form" method="post" enctype="multipart/form-data" action="<?= $this->escape(BASE_URL) ?>/uploads/create">
                <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">

                <section>
                    <h2>Resource information</h2>
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label" for="title">Resource title</label><input class="form-control" id="title" name="title" value="<?= $this->escape($old['title'] ?? '') ?>" required></div>
                        <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4" required><?= $this->escape($old['description'] ?? '') ?></textarea></div>
                        <div class="col-md-6"><label class="form-label" for="subject_id">Subject</label><select class="form-select" id="subject_id" name="subject_id" required><option value="0">Select subject</option><?php foreach ($subjects as $subject): ?><option value="<?= (int) $subject['id'] ?>" <?= (int) ($old['subject_id'] ?? 0) === (int) $subject['id'] ? 'selected' : '' ?>><?= $this->escape($subject['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label class="form-label" for="course_id">Course or program</label><select class="form-select" id="course_id" name="course_id"><option value="0">General / unspecified</option><?php foreach ($courses as $course): ?><option value="<?= (int) $course['id'] ?>" <?= (int) ($old['course_id'] ?? 0) === (int) $course['id'] ? 'selected' : '' ?>><?= $this->escape($course['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label class="form-label" for="topic">Topic</label><input class="form-control" id="topic" name="topic" value="<?= $this->escape($old['topic'] ?? '') ?>"></div>
                        <div class="col-md-6"><label class="form-label" for="school_id">School or organization</label><select class="form-select" id="school_id" name="school_id"><option value="0">Unspecified</option><?php foreach ($schools as $school): ?><option value="<?= (int) $school['id'] ?>" <?= (int) ($old['school_id'] ?? 0) === (int) $school['id'] ? 'selected' : '' ?>><?= $this->escape($school['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4"><label class="form-label" for="education_level">Education level</label><input class="form-control" id="education_level" name="education_level" value="<?= $this->escape($old['education_level'] ?? '') ?>" placeholder="Grade 12 / College"></div>
                        <div class="col-md-4"><label class="form-label" for="academic_year">Academic year</label><input class="form-control" id="academic_year" name="academic_year" value="<?= $this->escape($old['academic_year'] ?? '') ?>" placeholder="2026-2027"></div>
                        <div class="col-md-4"><label class="form-label" for="language">Language</label><input class="form-control" id="language" name="language" value="<?= $this->escape($old['language'] ?? 'English') ?>"></div>
                        <div class="col-md-6"><label class="form-label" for="resource_type">Resource type</label><select class="form-select" id="resource_type" name="resource_type"><option value="document">Document</option><option value="module">Module</option><option value="lecture_notes">Lecture notes</option><option value="activity">Activity</option></select></div>
                        <div class="col-md-6"><label class="form-label" for="category_id">Category</label><select class="form-select" id="category_id" name="category_id"><option value="0">Uncategorized</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>"><?= $this->escape($category['name']) ?></option><?php endforeach; ?></select></div>
                    </div>
                </section>

                <section>
                    <h2>Document and permission</h2>
                    <label class="upload-drop" for="document"><i class="bi bi-cloud-arrow-up"></i><strong>Choose a document</strong><span>PDF, DOCX, or PPTX - maximum 25 MB</span><input id="document" name="document" type="file" accept=".pdf,.docx,.pptx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.openxmlformats-officedocument.presentationml.presentation" required></label>
                    <label class="permission-check"><input type="checkbox" name="permission_confirmed" value="1" <?= (($old['permission_confirmed'] ?? '') === '1') ? 'checked' : '' ?>> I created this material or have permission to share it.</label>
                </section>

                <button class="btn btn-primary resource-submit" type="submit"><i class="bi bi-upload me-1"></i>Upload and queue for review</button>
            </form>
        </div>
    </main>
</body>
</html>
