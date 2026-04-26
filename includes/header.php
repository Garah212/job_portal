<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Job Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="/dashboard/job-portal/public/job_listing.php">🏢 Job Portal</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard/job-portal/public/job_listing.php">الوظائف</a>
                </li>
            </ul>

            <ul class="navbar-nav">

                <?php if (isset($_SESSION['user_id'])): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard/job-portal/public/dashboard.php">لوحة التحكم</a>
                    </li>

                    <?php if ($_SESSION['role'] === 'employer'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard/job-portal/public/manage_jobs.php">وظائفي</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard/job-portal/public/add_job.php">+ إضافة وظيفة</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard/job-portal/public/view_my_applications.php">طلباتي</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard/job-portal/public/profile.php">👤 <?= htmlspecialchars($_SESSION['name']) ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard/job-portal/public/logout.php">تسجيل خروج</a>
                    </li>

                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard/job-portal/public/login.php">تسجيل دخول</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard/job-portal/public/register.php">تسجيل</a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<div class="container">