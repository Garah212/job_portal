<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Job.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$jobObj = new Job($conn);

if ($_SESSION['role'] === 'employer') {

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM jobs WHERE employer_id = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $totalJobs = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM jobs WHERE employer_id = ? AND status = 'open'");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $openJobs = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM applications a JOIN jobs j ON a.job_id = j.id WHERE j.employer_id = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $totalApps = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM applications a JOIN jobs j ON a.job_id = j.id WHERE j.employer_id = ? AND a.status = 'pending'");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $pendingApps = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare(
        "SELECT a.*, j.title AS job_title, u.name AS applicant_name
         FROM applications a
         JOIN jobs j ON a.job_id = j.id
         JOIN users u ON a.user_id = u.id
         WHERE j.employer_id = ?
         ORDER BY a.created_at DESC LIMIT 5"
    );
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $latestApps = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

} else {

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM applications WHERE user_id = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $totalApps = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM applications WHERE user_id = ? AND status = 'accepted'");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $acceptedApps = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM applications WHERE user_id = ? AND status = 'pending'");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $pendingApps = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare(
        "SELECT a.*, j.title AS job_title, u.name AS employer_name
         FROM applications a
         JOIN jobs j ON a.job_id = j.id
         JOIN users u ON j.employer_id = u.id
         WHERE a.user_id = ?
         ORDER BY a.created_at DESC LIMIT 5"
    );
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $latestApps = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<h3 class="mb-4">مرحباً، <?= htmlspecialchars($_SESSION['name']) ?> 👋</h3>

<?php if ($_SESSION['role'] === 'employer'): ?>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h2 class="text-primary"><?= $totalJobs ?></h2>
                    <p class="mb-0">إجمالي الوظائف</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h2 class="text-success"><?= $openJobs ?></h2>
                    <p class="mb-0">وظائف مفتوحة</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center border-info">
                <div class="card-body">
                    <h2 class="text-info"><?= $totalApps ?></h2>
                    <p class="mb-0">إجمالي الطلبات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center border-warning">
                <div class="card-body">
                    <h2 class="text-warning"><?= $pendingApps ?></h2>
                    <p class="mb-0">طلبات جديدة</p>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>آخر الطلبات</h5>
        <a href="manage_jobs.php" class="btn btn-outline-primary btn-sm">إدارة الوظائف</a>
    </div>

    <?php if (empty($latestApps)): ?>
        <div class="alert alert-info">لا توجد طلبات بعد</div>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>المتقدم</th>
                    <th>الوظيفة</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latestApps as $app): ?>
                    <tr>
                        <td><?= htmlspecialchars($app['applicant_name']) ?></td>
                        <td><?= htmlspecialchars($app['job_title']) ?></td>
                        <td>
                            <?php if ($app['status'] === 'pending'): ?>
                                <span class="badge bg-warning text-dark">قيد المراجعة</span>
                            <?php elseif ($app['status'] === 'accepted'): ?>
                                <span class="badge bg-success">مقبول</span>
                            <?php else: ?>
                                <span class="badge bg-danger">مرفوض</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('Y-m-d', strtotime($app['created_at'])) ?></td>
                        <td>
                            <a href="view_applications.php?job_id=<?= $app['job_id'] ?>"
                               class="btn btn-sm btn-outline-primary">عرض</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

<?php else: ?>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h2 class="text-primary"><?= $totalApps ?></h2>
                    <p class="mb-0">إجمالي طلباتي</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h2 class="text-success"><?= $acceptedApps ?></h2>
                    <p class="mb-0">طلبات مقبولة</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center border-warning">
                <div class="card-body">
                    <h2 class="text-warning"><?= $pendingApps ?></h2>
                    <p class="mb-0">قيد المراجعة</p>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>آخر طلباتي</h5>
        <a href="job_listing.php" class="btn btn-outline-primary btn-sm">تصفح الوظائف</a>
    </div>

    <?php if (empty($latestApps)): ?>
        <div class="alert alert-info">
            لم تتقدم على أي وظيفة بعد.
            <a href="job_listing.php">تصفح الوظائف</a>
        </div>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>الوظيفة</th>
                    <th>الشركة</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latestApps as $app): ?>
                    <tr>
                        <td><?= htmlspecialchars($app['job_title']) ?></td>
                        <td><?= htmlspecialchars($app['employer_name']) ?></td>
                        <td>
                            <?php if ($app['status'] === 'pending'): ?>
                                <span class="badge bg-warning text-dark">قيد المراجعة</span>
                            <?php elseif ($app['status'] === 'accepted'): ?>
                                <span class="badge bg-success">مقبول</span>
                            <?php else: ?>
                                <span class="badge bg-danger">مرفوض</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('Y-m-d', strtotime($app['created_at'])) ?></td>
                        <td>
                            <a href="job_details.php?id=<?= $app['job_id'] ?>"
                               class="btn btn-sm btn-outline-primary">عرض</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>