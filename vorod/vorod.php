<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        die("لطفاً ایمیل و رمز عبور را وارد کنید.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("فرمت ایمیل صحیح نیست.");
    }

    $stmt = $mysqli->prepare("SELECT id, password, role, first_name, last_name FROM users WHERE email = ?");
    if (!$stmt) {
        die("خطا در آماده‌سازی کوئری: " . $mysqli->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $stmt->close();
        die("ایمیل یا رمز عبور اشتباه است.");
    }

    $user = $result->fetch_assoc();
    $stmt->close();

    if (!password_verify($password, $user['password'])) {
        die("ایمیل یا رمز عبور اشتباه است.");
    }

    $_SESSION['user_id']   = $user['id'];
    $_SESSION['role']      = $user['role'];

    if ($user['role'] === 'employer' && !empty($user['first_name'])) {
        $_SESSION['full_name'] = $user['first_name'];
    } else {
        $_SESSION['full_name'] = trim($user['first_name'] . " " . $user['last_name']);
    }

    if ($user['role'] === 'jobseeker') {
        header("Location: ../dashboard/dashboard.php");
    } elseif ($user['role'] === 'employer') {
        header("Location: ../karfarmadashboard/karfarmadashboard.php");
    } else {
        die("نقش کاربر نامعتبر است.");
    }
    exit;

} else {
    header("Location: vorod.html");
    exit;
}
?>