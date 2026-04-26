<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// فقط صاحب العمل
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header('Location: job_listing.php');
    exit();
}

$appId  = isset($_GET['id'])     ? (int)$_GET['id']     : 0;
$status = isset($_GET['status']) ? $_GET['status']       : '';
$jobId  = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;

// تحقق أن الحالة صحيحة
if (!in_array($status, ['accepted', 'rejected'])) {
    header('Location: manage_jobs.php');
    exit();
}

// تحقق أن الطلب يخص وظيفة تابعة لهذا صاحب العمل
$stmt = $conn->prepare(
    "UPDATE applications a
     JOIN jobs j ON a.job_id = j.id
     SET a.status = ?
     WHERE a.id = ? AND j.employer_id = ?"
);
$stmt->bind_param('sii', $status, $appId, $_SESSION['user_id']);
$stmt->execute();
$stmt->close();

header("Location: view_applications.php?job_id={$jobId}");
exit();