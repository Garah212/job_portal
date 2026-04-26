<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Job.php';

$jobObj   = new Job($conn);
$keyword  = trim($_GET['keyword']  ?? '');
$location = trim($_GET['location'] ?? '');
$type     = trim($_GET['type']     ?? '');

$jobs = $jobObj->search($keyword, $location, $type);
?>

<h3 class="mb-4">نتائج البحث</h3>

<!-- فورم البحث -->
<form method="GET" class="mb-4">
    <div class="row g-2">

        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control"
                   placeholder="اسم الوظيفة..."
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>

        <div class="col-md-3">
            <input type="text" name="location" class="form-control"
                   placeholder="المدينة..."
                   value="<?= htmlspecialchars($location) ?>">
        </div>

        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="">كل الأنواع</option>
                <option value="full_time" <?= $type === 'full_time' ? 'selected' : '' ?>>دوام كامل</option>
                <option value="part_time" <?= $type === 'part_time' ? 'selected' : '' ?>>دوام جزئي</option>
                <option value="remote"    <?= $type === 'remote'    ? 'selected' : '' ?>>عن بُعد</option>
                <option value="contract"  <?= $type === 'contract'  ? 'selected' : '' ?>>عقد مؤقت</option>
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">بحث</button>
        </div>

    </div>
</form>

<!-- النتائج -->
<?php if (empty($jobs)): ?>
    <div class="alert alert-info">لا توجد نتائج للبحث</div>

<?php else: ?>
    <p class="text-muted mb-3">وجدنا <strong><?= count($jobs) ?></strong> وظيفة</p>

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
                    <p class="text-muted mb-2">📅 آخر موعد: <?= $job['deadline'] ?></p>
                <?php endif; ?>

                <a href="job_details.php?id=<?= $job['id'] ?>"
                   class="btn btn-outline-primary btn-sm">عرض التفاصيل</a>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>