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
$user    = $userObj->getById($_SESSION['user_id']);
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']    ?? '');
    $location = trim($_POST['location'] ?? '');
    $bio      = trim($_POST['bio']      ?? '');

    if (empty($name)) {
        $error = 'الاسم مطلوب';
    } else {
        $result = $userObj->updateProfile(
            $_SESSION['user_id'],
            $name, $phone, $location, $bio
        );

        if ($result) {
            $_SESSION['name'] = $name; // تحديث الاسم في الـ session
            $success = 'تم تحديث الملف الشخصي بنجاح!';
            $user    = $userObj->getById($_SESSION['user_id']);
        } else {
            $error = 'حدث خطأ، حاول مرة ثانية';
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-7">

        <h3 class="mb-4">الملف الشخصي</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label>الاسم *</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($user['name']) ?>">
            </div>

            <div class="mb-3">
                <label>الإيميل</label>
                <input type="email" class="form-control"
                       value="<?= htmlspecialchars($user['email']) ?>" disabled>
                <small class="text-muted">لا يمكن تغيير الإيميل</small>
            </div>

            <div class="mb-3">
                <label>رقم الجوال</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>المدينة</label>
                <input type="text" name="location" class="form-control"
                        value="<?= htmlspecialchars($user['location'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>نبذة شخصية</label>
                <textarea name="bio" class="form-control" rows="4"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">حفظ التعديلات</button>

        </form>

        <hr>

        <div class="text-center">
            <a href="change_password.php" class="btn btn-outline-secondary">تغيير كلمة المرور</a>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>