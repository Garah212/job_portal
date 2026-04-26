<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Job.php';

$jobObj = new Job($conn);

// الصفحة الحالية
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// جلب الوظائف والعدد الكلي
$jobs      = $jobObj->getAll($page, 10);
$total     = $jobObj->countAll();
$totalPages = ceil($total / 10);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>الوظائف المتاحة</h3>
    <span class="text-muted"><?= $total ?> وظيفة</span>
</div>

<!-- البحث السريع -->
<form method="GET" action="search_results.php" class="mb-4">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" name="keyword" class="form-control" placeholder="اسم الوظيفة...">
        </div>
        <div class="col-md-4">
            <input type="text" name="location" class="form-control" placeholder="المدينة...">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">بحث</button>
        </div>
    </div>
</form>

<!-- قائمة الوظائف -->
<?php if (empty($jobs)): ?>
    <div class="alert alert-info">لا توجد وظائف متاحة حالياً</div>

<?php else: ?>
    <?php foreach ($jobs as $job): ?>
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title"><?= htmlspecialchars($job['title']) ?></h5>
                    <span class="badge bg-primary"><?= htmlspecialchars($job['type']) ?></span>
                </div>

                <p class="text-muted mb-1">🏢 <?= htmlspecialchars($job['employer_name']) ?></p>
                <p class="text-muted mb-1">📍 <?= htmlspecialchars($job['location'] ?? 'غير محدد') ?></p>

                <?php if ($job['salary_min']): ?>
                    <p class="text-muted mb-1">
                        💰 <?= number_format($job['salary_min']) ?> - <?= number_format($job['salary_max']) ?> ريال
                    </p>
                <?php endif; ?>

                <?php if ($job['deadline']): ?>
                    <p class="text-muted mb-2">
                        📅 آخر موعد: <?= $job['deadline'] ?>
                    </p>
                <?php endif; ?>

                <a href="job_details.php?id=<?= $job['id'] ?>" class="btn btn-outline-primary btn-sm">
                    عرض التفاصيل
                </a>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">

                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page - 1 ?>">السابق</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page + 1 ?>">التالي</a>
                    </li>
                <?php endif; ?>

            </ul>
        </nav>
    <?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>