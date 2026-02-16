<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $coName   = trim($_POST['coName'] ?? '');
    $size     = $_POST['size'] ?? '';
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $province = trim($_POST['province'] ?? '');
    $city     = trim($_POST['city'] ?? '');

    if (empty($coName) || empty($size) || empty($email) || empty($password) || empty($province) || empty($city)) {
        die("لطفاً تمام فیلدها را پر کنید.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("ایمیل نامعتبر است.");
    }

    $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        die("این ایمیل قبلاً ثبت شده است.");
    }
    $stmt->close();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $mysqli->autocommit(false);

    $stmt = $mysqli->prepare("
        INSERT INTO users (email, password, province, city, role, first_name)
        VALUES (?, ?, ?, ?, 'employer', ?)
    ");
    $stmt->bind_param("sssss", $email, $hashedPassword, $province, $city, $coName);

    if (!$stmt->execute()) {
        $mysqli->rollback();
        $mysqli->autocommit(true);
        die("خطا در ثبت کاربر: " . $stmt->error);
    }
    $userId = $mysqli->insert_id;
    $stmt->close();

    $stmt = $mysqli->prepare("
        INSERT INTO companies (user_id, company_name, company_size)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iss", $userId, $coName, $size);

    if (!$stmt->execute()) {
        $mysqli->rollback();
        $mysqli->autocommit(true);
        die("خطا در ثبت شرکت: " . $stmt->error);
    }
    $stmt->close();

    $mysqli->commit();
    $mysqli->autocommit(true);

    $_SESSION['user_id'] = $userId;
    $_SESSION['role'] = 'employer';
    $_SESSION['full_name'] = $coName;

    header("Location: ../karfarmadashboard/karfarmadashboard.php");
    exit;

} else {
    header("Location: karfarma.html");
    exit;
}
?>