<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Job.php';

// فقط صاحب العمل
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header('Location: job_listing.php');
    exit();
}

$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$jobObj = new Job($conn);
$jobObj->delete($id, $_SESSION['user_id']);

header('Location: manage_jobs.php');
exit();