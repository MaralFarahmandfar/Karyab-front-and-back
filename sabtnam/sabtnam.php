<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName  = trim($_POST['lastName'] ?? '');
    $gender    = $_POST['gender'] ?? null;
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $eduLevel  = $_POST['educationLevel'] ?? null;
    $major     = trim($_POST['major'] ?? '');
    $province  = trim($_POST['province'] ?? '');
    $city      = trim($_POST['city'] ?? '');

    if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || 
        empty($province) || empty($city)) {
        die("لطفاً تمام فیلدهای الزامی را پر کنید.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("فرمت ایمیل صحیح نیست.");
    }

    $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        die("این ایمیل قبلاً ثبت‌ نام شده است.");
    }
    $stmt->close();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("
        INSERT INTO users 
        (first_name, last_name, gender, email, password, education_level, major, province, city, role)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'jobseeker')
    ");

    $stmt->bind_param(
        "sssssssss",
        $firstName, $lastName, $gender, $email, $hashedPassword,
        $eduLevel, $major, $province, $city
    );

    if ($stmt->execute()) {
        $userId = $mysqli->insert_id;

        $_SESSION['user_id'] = $userId;
        $_SESSION['role'] = 'jobseeker';
        $_SESSION['full_name'] = $firstName . " " . $lastName;

        $stmt->close();
        header("Location: ../dashboard/dashboard.php");
        exit;
    } else {
        $stmt->close();
        die("خطا در ثبت‌نام: " . $mysqli->error);
    }

} else {
    header("Location: sabtnam.html");
    exit;
}
?>