<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';

// فقط الباحث عن عمل
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    header('Location: job_listing.php');
    exit();
}

// جلب كل طلبات هذا المستخدم
$stmt = $conn->prepare(
    "SELECT a.*, j.title AS job_title, j.location, j.type, u.name AS employer_name
     FROM applications a
     JOIN jobs j ON a.job_id = j.id
     JOIN users u ON j.employer_id = u.id
     WHERE a.user_id = ?
     ORDER BY a.created_at DESC"
);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result       = $stmt->get_result();
$applications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<h3 class="mb-4">طلباتي</h3>

<?php if (empty($applications)): ?>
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
                <th>النوع</th>
                <th>الحالة</th>
                <th>تاريخ التقديم</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($applications as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app['job_title']) ?></td>
                    <td><?= htmlspecialchars($app['employer_name']) ?></td>
                    <td><?= htmlspecialchars($app['type']) ?></td>
                    <td>
                        <?php if ($app['status'] === 'pending'): ?>
                            <span class="badge bg-warning text-dark">قيد المراجعة</span>
                        <?php elseif ($app['status'] === 'accepted'): ?>
                            <span class="badge bg-success">مقبول ✓</span>
                        <?php else: ?>
                            <span class="badge bg-danger">مرفوض</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('Y-m-d', strtotime($app['created_at'])) ?></td>
                    <td>
                        <a href="job_details.php?id=<?= $app['job_id'] ?>"
                         class="btn btn-sm btn-outline-primary">عرض الوظيفة</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>