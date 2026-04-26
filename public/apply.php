<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Job.php';

// فقط الباحث عن عمل
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    header('Location: job_listing.php');
    exit();
}

$jobObj = new Job($conn);
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$job    = $jobObj->getById($id);

// تحقق أن الوظيفة موجودة ومفتوحة
if (!$job || $job['status'] === 'closed' || $jobObj->isExpired($job)) {
    echo '<div class="alert alert-warning">هذه الوظيفة غير متاحة للتقديم</div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit();
}

// هل تقدم مسبقاً؟
$stmt = $conn->prepare("SELECT id FROM applications WHERE job_id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$stmt->store_result();
$alreadyApplied = $stmt->num_rows > 0;
$stmt->close();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$alreadyApplied) {

    $coverLetter = trim($_POST['cover_letter'] ?? '');

    // التحقق من الملف
    if (empty($_FILES['resume']['name'])) {
        $error = 'يرجى رفع ملف السيرة الذاتية';

    } elseif ($_FILES['resume']['type'] !== 'application/pdf') {
        $error = 'يجب أن يكون الملف بصيغة PDF فقط';

    } elseif ($_FILES['resume']['size'] > 2 * 1024 * 1024) {
        $error = 'حجم الملف يجب أن لا يتجاوز 2 ميجابايت';

    } else {
        // حفظ الملف باسم عشوائي
        $uploadDir  = __DIR__ . '/../uploads/resumes/';
        $fileName   = uniqid() . '_' . $_SESSION['user_id'] . '.pdf';
        $filePath   = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['resume']['tmp_name'], $filePath)) {

            $resumePath = 'uploads/resumes/' . $fileName;

            $stmt = $conn->prepare(
                "INSERT INTO applications (job_id, user_id, resume_path, cover_letter)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param('iiss', $id, $_SESSION['user_id'], $resumePath, $coverLetter);

            if ($stmt->execute()) {
                $success = 'تم تقديم طلبك بنجاح!';
                $alreadyApplied = true;
            } else {
                $error = 'حدث خطأ، حاول مرة ثانية';
            }
            $stmt->close();

        } else {
            $error = 'فشل رفع الملف، تحقق من مجلد uploads';
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-7">

        <h3 class="mb-1">التقديم على وظيفة</h3>
        <p class="text-muted mb-4"><?= htmlspecialchars($job['title']) ?> — <?= htmlspecialchars($job['employer_name']) ?></p>

        <?php if ($alreadyApplied && empty($success)): ?>
            <div class="alert alert-info">لقد تقدمت على هذه الوظيفة مسبقاً</div>
            <a href="view_my_applications.php" class="btn btn-outline-primary">عرض طلباتي</a>

        <?php elseif ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
            <a href="view_my_applications.php" class="btn btn-primary">عرض طلباتي</a>

        <?php else: ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label>السيرة الذاتية (PDF فقط، أقل من 2MB) *</label>
                    <input type="file" name="resume" class="form-control" accept=".pdf">
                </div>

                <div class="mb-3">
                    <label>رسالة تغطية (اختياري)</label>
                    <textarea name="cover_letter" class="form-control" rows="4"
                                placeholder="اكتب شيئاً عن نفسك وسبب اهتمامك بهذه الوظيفة..."><?= htmlspecialchars($_POST['cover_letter'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100">إرسال الطلب</button>

            </form>

        <?php endif; ?>

        <a href="job_details.php?id=<?= $id ?>" class="btn btn-outline-secondary mt-3">عودة</a>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
