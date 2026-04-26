<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';

// يجب تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userObj = new User($conn);
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $oldPassword = $_POST['old_password'];
    $newPassword = $_POST['new_password'];
    $confirm     = $_POST['confirm'];

    if (empty($oldPassword) || empty($newPassword) || empty($confirm)) {
        $error = 'جميع الحقول مطلوبة';

    } elseif (strlen($newPassword) < 6) {
        $error = 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل';

    } elseif ($newPassword !== $confirm) {
        $error = 'كلمة المرور الجديدة وتأكيدها غير متطابقتين';

    } else {
        $result = $userObj->changePassword(
            $_SESSION['user_id'],
            $oldPassword,
            $newPassword
        );

        if ($result) {
            $success = 'تم تغيير كلمة المرور بنجاح!';
        } else {
            $error = 'كلمة المرور القديمة غير صحيحة';
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>تغيير كلمة المرور</h3>
            <a href="profile.php" class="btn btn-outline-secondary">عودة</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label>كلمة المرور القديمة</label>
                <input type="password" name="old_password" class="form-control">
            </div>

            <div class="mb-3">
                <label>كلمة المرور الجديدة</label>
                <input type="password" name="new_password" class="form-control">
            </div>

            <div class="mb-3">
                <label>تأكيد كلمة المرور الجديدة</label>
                <input type="password" name="confirm" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">تغيير كلمة المرور</button>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>