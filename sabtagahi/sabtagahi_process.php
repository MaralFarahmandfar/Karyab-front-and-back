<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    die("فقط کارفرمایان می‌توانند آگهی ثبت کنند.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $company     = trim($_POST['company'] ?? '');
    $salary      = $_POST['salary'] ?? null;
    $benefits    = trim($_POST['benefits'] ?? '');
    $skills      = trim($_POST['skills'] ?? '');

    if (empty($title) || empty($company)) {
        die("عنوان شغلی و نام شرکت الزامی است.");
    }

    $salary = $salary === '' ? null : (int)$salary;

    $employer_id = $_SESSION['user_id'];

    $stmt = $mysqli->prepare("
        INSERT INTO job_ads (employer_id, title, company_name, salary, benefits, skills)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("ississ", $employer_id, $title, $company, $salary, $benefits, $skills);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: ../agahi/agahi.php?success=1");
        exit;
    } else {
        $stmt->close();
        die("خطا در ثبت آگهی: " . $mysqli->error);
    }

} else {
    header("Location: sabtagahi.html");
    exit;
}
?>