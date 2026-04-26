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
$jobId  = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;
$job    = $jobObj->getById($jobId);

// تحقق أن الوظيفة تخصه
if (!$job || $job['employer_id'] != $_SESSION['user_id']) {
    header('Location: manage_jobs.php');
    exit();
}

// جلب كل المتقدمين على هذه الوظيفة
$stmt = $conn->prepare(
    "SELECT a.*, u.name AS applicant_name, u.email, u.phone, u.location
     FROM applications a
     JOIN users u ON a.user_id = u.id
     WHERE a.job_id = ?
     ORDER BY a.created_at DESC"
);
$stmt->bind_param('i', $jobId);
$stmt->execute();
$result       = $stmt->get_result();
$applications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">المتقدمون على الوظيفة</h3>
        <p class="text-muted mb-0"><?= htmlspecialchars($job['title']) ?></p>
    </div>
    <a href="manage_jobs.php" class="btn btn-outline-secondary">عودة</a>
</div>

<?php if (empty($applications)): ?>
    <div class="alert alert-info">لا يوجد متقدمون على هذه الوظيفة بعد</div>

<?php else: ?>
    <p class="text-muted mb-3">إجمالي المتقدمين: <strong><?= count($applications) ?></strong></p>

    <?php foreach ($applications as $app): ?>
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">

                    <div>
                        <h5 class="mb-1"><?= htmlspecialchars($app['applicant_name']) ?></h5>
                        <p class="text-muted mb-1">📧 <?= htmlspecialchars($app['email']) ?></p>

                        <?php if ($app['phone']): ?>
                            <p class="text-muted mb-1">📞 <?= htmlspecialchars($app['phone']) ?></p>
                        <?php endif; ?>

                        <?php if ($app['location']): ?>
                            <p class="text-muted mb-1">📍 <?= htmlspecialchars($app['location']) ?></p>
                        <?php endif; ?>

                        <p class="text-muted mb-2">
                            📅 تاريخ التقديم: <?= date('Y-m-d', strtotime($app['created_at'])) ?>
                        </p>

                        <?php if ($app['cover_letter']): ?>
                            <p class="mb-2">
                                <strong>رسالة التغطية:</strong><br>
                                <?= nl2br(htmlspecialchars($app['cover_letter'])) ?>
                            </p>
                        <?php endif; ?>

                        <!-- رابط تحميل السيرة الذاتية -->
                        <a href="/dashboard/job-portal/<?= $app['resume_path'] ?>"
                           class="btn btn-sm btn-outline-primary" target="_blank">
                            تحميل السيرة الذاتية
                        </a>
                    </div>

                    <!-- حالة الطلب وأزرار التغيير -->
                    <div class="text-center" style="min-width: 140px">

                        <?php if ($app['status'] === 'pending'): ?>
                            <span class="badge bg-warning text-dark d-block mb-2">قيد المراجعة</span>
                        <?php elseif ($app['status'] === 'accepted'): ?>
                            <span class="badge bg-success d-block mb-2">مقبول ✓</span>
                        <?php else: ?>
                            <span class="badge bg-danger d-block mb-2">مرفوض</span>
                        <?php endif; ?>

                        <?php if ($app['status'] !== 'accepted'): ?>
                            <a href="update_application.php?id=<?= $app['id'] ?>&status=accepted&job_id=<?= $jobId ?>"
                               class="btn btn-sm btn-success w-100 mb-1">قبول</a>
                        <?php endif; ?>

                        <?php if ($app['status'] !== 'rejected'): ?>
                            <a href="update_application.php?id=<?= $app['id'] ?>&status=rejected&job_id=<?= $jobId ?>"
                               class="btn btn-sm btn-danger w-100"
                               onclick="return confirm('هل أنت متأكد من الرفض؟')">رفض</a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>