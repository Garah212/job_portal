<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Job.php';

$jobObj = new Job($conn);

// تحقق من الـ ID
$id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$job = $jobObj->getById($id);

// إذا الوظيفة غير موجودة
if (!$job) {
    echo '<div class="alert alert-danger">الوظيفة غير موجودة</div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit();
}

$expired = $jobObj->isExpired($job);
?>

<div class="row">
    <div class="col-md-8">

        <!-- تفاصيل الوظيفة -->
        <div class="card mb-4">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h3><?= htmlspecialchars($job['title']) ?></h3>
                    <span class="badge bg-<?= $job['status'] === 'open' ? 'success' : 'secondary' ?>">
                        <?= $job['status'] === 'open' ? 'مفتوحة' : 'مغلقة' ?>
                    </span>
                </div>

                <p>🏢 <strong><?= htmlspecialchars($job['employer_name']) ?></strong></p>
                <p>📍 <?= htmlspecialchars($job['location'] ?? 'غير محدد') ?></p>
                <p>💼 <?= htmlspecialchars($job['type']) ?></p>

                <?php if ($job['salary_min']): ?>
                    <p>💰 <?= number_format($job['salary_min']) ?> - <?= number_format($job['salary_max']) ?> ريال</p>
                <?php endif; ?>

                <?php if ($job['deadline']): ?>
                    <p>📅 آخر موعد للتقديم: <strong><?= $job['deadline'] ?></strong></p>
                <?php endif; ?>

                <hr>
                <h5>تفاصيل الوظيفة</h5>
                <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>

            </div>
        </div>

    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">

                <?php if (!isset($_SESSION['user_id'])): ?>
                    <!-- زائر -->
                    <p>سجّل دخول للتقديم على هذه الوظيفة</p>
                    <a href="login.php" class="btn btn-primary w-100">تسجيل الدخول</a>

                <?php elseif ($_SESSION['role'] === 'employer'): ?>
                    <!-- صاحب عمل -->
                    <p class="text-muted">أصحاب العمل لا يمكنهم التقديم</p>

                <?php elseif ($job['status'] === 'closed' || $expired): ?>
                    <!-- الوظيفة منتهية -->
                    <div class="alert alert-warning">هذه الوظيفة لم تعد متاحة للتقديم</div>

                <?php else: ?>
                    <!-- باحث عن عمل -->
                    <a href="apply.php?id=<?= $job['id'] ?>" class="btn btn-success w-100 mb-2">
                        تقدم الآن
                    </a>
                <?php endif; ?>

                <a href="job_listing.php" class="btn btn-outline-secondary w-100 mt-2">
                    عودة للوظائف
                </a>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>