<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Job.php';

// فقط صاحب العمل
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header('Location: job_listing.php');
    exit();
}

$jobObj = new Job($conn);
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$job    = $jobObj->getById($id);

// تحقق أن الوظيفة موجودة وتخص هذا الشخص
if (!$job || $job['employer_id'] != $_SESSION['user_id']) {
    header('Location: manage_jobs.php');
    exit();
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $location    = trim($_POST['location']);
    $salaryMin   = !empty($_POST['salary_min']) ? (float)$_POST['salary_min'] : 0;
    $salaryMax   = !empty($_POST['salary_max']) ? (float)$_POST['salary_max'] : 0;
    $type        = $_POST['type'];
    $status      = $_POST['status'];
    $deadline    = !empty($_POST['deadline']) ? $_POST['deadline'] : null;

    if (empty($title) || empty($description)) {
        $error = 'عنوان الوظيفة والوصف مطلوبان';

    } else {
        $result = $jobObj->update(
            $id, $_SESSION['user_id'],
            $title, $description, $location,
            $salaryMin, $salaryMax, $type, $status, $deadline
        );

        if ($result) {
            $success = 'تم تحديث الوظيفة بنجاح!';
            $job     = $jobObj->getById($id); // تحديث البيانات
        } else {
            $error = 'حدث خطأ، حاول مرة ثانية';
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>تعديل الوظيفة</h3>
            <a href="manage_jobs.php" class="btn btn-outline-secondary">عودة</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label>عنوان الوظيفة *</label>
                <input type="text" name="title" class="form-control"
                       value="<?= htmlspecialchars($job['title']) ?>">
            </div>

            <div class="mb-3">
                <label>وصف الوظيفة *</label>
                <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($job['description']) ?></textarea>
            </div>

            <div class="mb-3">
                <label>المدينة</label>
                <input type="text" name="location" class="form-control"
                       value="<?= htmlspecialchars($job['location'] ?? '') ?>">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>الراتب الأدنى</label>
                    <input type="number" name="salary_min" class="form-control"
                           value="<?= $job['salary_min'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>الراتب الأعلى</label>
                    <input type="number" name="salary_max" class="form-control"
                           value="<?= $job['salary_max'] ?? '' ?>">
                </div>
            </div>

            <div class="mb-3">
                <label>نوع الوظيفة</label>
                <select name="type" class="form-select">
                    <option value="full_time" <?= $job['type'] === 'full_time' ? 'selected' : '' ?>>دوام كامل</option>
                    <option value="part_time" <?= $job['type'] === 'part_time' ? 'selected' : '' ?>>دوام جزئي</option>
                    <option value="remote"    <?= $job['type'] === 'remote'    ? 'selected' : '' ?>>عن بُعد</option>
                    <option value="contract"  <?= $job['type'] === 'contract'  ? 'selected' : '' ?>>عقد مؤقت</option>
                </select>
            </div>

            <div class="mb-3">
                <label>حالة الوظيفة</label>
                <select name="status" class="form-select">
                    <option value="open"   <?= $job['status'] === 'open'   ? 'selected' : '' ?>>مفتوحة</option>
                    <option value="closed" <?= $job['status'] === 'closed' ? 'selected' : '' ?>>مغلقة</option>
                </select>
            </div>

            <div class="mb-3">
                <label>آخر موعد للتقديم</label>
                <input type="date" name="deadline" class="form-control"
                        value="<?= $job['deadline'] ?? '' ?>">
            </div>

            <button type="submit" class="btn btn-primary w-100">حفظ التعديلات</button>

        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>