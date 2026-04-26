<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';

// إذا مسجل دخول ما يحتاج يسجل مرة ثانية
if (isset($_SESSION['user_id'])) {
    header('Location: job_listing.php');
    exit();
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];
    $role     = $_POST['role'];

    // التحقق من الحقول
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = 'جميع الحقول مطلوبة';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'الإيميل غير صحيح';

    } elseif (strlen($password) < 6) {
        $error = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';

    } elseif ($password !== $confirm) {
        $error = 'كلمة المرور وتأكيدها غير متطابقتين';

    } else {
        $userObj = new User($conn);
        $result  = $userObj->register($name, $email, $password, $role);

        if ($result) {
            $success = 'تم التسجيل بنجاح! يمكنك تسجيل الدخول الآن.';
        } else {
            $error = 'هذا الإيميل مستخدم مسبقاً';
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">

        <h3 class="mb-4">إنشاء حساب جديد</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= $success ?>
                <a href="login.php">تسجيل الدخول</a>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label>الاسم</label>
                <input type="text" name="name" class="form-control"
                        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>الإيميل</label>
                <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>كلمة المرور</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="mb-3">
                <label>تأكيد كلمة المرور</label>
                <input type="password" name="confirm" class="form-control">
            </div>

            <div class="mb-3">
                <label>نوع الحساب</label>
                <select name="role" class="form-select">
                    <option value="">-- اختر --</option>
                    <option value="jobseeker" <?= ($_POST['role'] ?? '') === 'jobseeker' ? 'selected' : '' ?>>
                        باحث عن عمل
                    </option>
                    <option value="employer" <?= ($_POST['role'] ?? '') === 'employer' ? 'selected' : '' ?>>
                        صاحب عمل
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">تسجيل</button>

        </form>

        <p class="mt-3 text-center">
            عندك حساب؟ <a href="login.php">سجّل دخول</a>
        </p>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>