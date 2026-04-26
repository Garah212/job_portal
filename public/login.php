<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';

// إذا مسجل دخول ما يحتاج يدخل مرة ثانية
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'employer') {
        header('Location: manage_jobs.php');
    } else {
        header('Location: job_listing.php');
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'جميع الحقول مطلوبة';

    } else {
        $userObj = new User($conn);
        $user    = $userObj->login($email, $password);

        if ($user) {
            // حفظ بيانات المستخدم في الـ session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            // توجيه حسب نوع الحساب
            if ($user['role'] === 'employer') {
                header('Location: manage_jobs.php');
            } else {
                header('Location: job_listing.php');
            }
            exit();

        } else {
            $error = 'الإيميل أو كلمة المرور غير صحيحة';
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">

        <h3 class="mb-4">تسجيل الدخول</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label>الإيميل</label>
                <input type="email" name="email" class="form-control"
                     value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>كلمة المرور</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">دخول</button>

        </form>

        <p class="mt-3 text-center">
            ما عندك حساب؟ <a href="register.php">سجّل الآن</a>
        </p>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>