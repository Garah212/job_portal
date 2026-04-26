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
$jobs   = $jobObj->getByEmployer($_SESSION['user_id']);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>وظائفي</h3>
    <a href="add_job.php" class="btn btn-primary">+ إضافة وظيفة</a>
</div>

<?php if (empty($jobs)): ?>
    <div class="alert alert-info">لم تضف أي وظائف بعد</div>

<?php else: ?>
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>عنوان الوظيفة</th>
                <th>النوع</th>
                <th>الحالة</th>
                <th>المتقدمون</th>
                <th>آخر موعد</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jobs as $job): ?>
                <tr>
                    <td><?= htmlspecialchars($job['title']) ?></td>
                    <td><?= htmlspecialchars($job['type']) ?></td>
                    <td>
                        <span class="badge bg-<?= $job['status'] === 'open' ? 'success' : 'secondary' ?>">
                            <?= $job['status'] === 'open' ? 'مفتوحة' : 'مغلقة' ?>
                        </span>
                    </td>
                    <td>
                        <a href="view_applications.php?job_id=<?= $job['id'] ?>">
                            <?= $job['applicant_count'] ?> متقدم
                        </a>
                    </td>
                    <td><?= $job['deadline'] ?? '—' ?></td>
                    <td>
                        <a href="edit_job.php?id=<?= $job['id'] ?>"
                           class="btn btn-sm btn-outline-primary">تعديل</a>

                        <a href="delete_job.php?id=<?= $job['id'] ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('هل أنت متأكد من حذف هذه الوظيفة؟')">حذف</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>