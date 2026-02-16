<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/vorod.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'jobseeker';

if ($role === 'employer') {

    $stmt = $mysqli->prepare("SELECT company_name FROM companies WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($display_name);
    $stmt->fetch();
    $stmt->close();
    $display_name = $display_name ?: "کارفرما";
    $dashboard_file = "karfarmadashboard.php";
} else {

    $stmt = $mysqli->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($first_name, $last_name);
    $stmt->fetch();
    $stmt->close();
    $display_name = trim($first_name . " " . $last_name);
    $display_name = $display_name ?: "کارجو";
    $dashboard_file = "dashboard.php";
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karyab</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <input type="checkbox" id="sidebarToggle" hidden>
    <input type="checkbox" id="notifToggle" hidden>
    <input type="checkbox" id="profileToggle" hidden>

    <div id="header">
        <div class="header-left">
            <label class="notif-wrapper" for="notifToggle">
                <div class="bell">
                    <img id="bellimg" src="..\icons\bell.svg" alt="notification">
                </div>
                <div id="notificationBox" dir="rtl">
                    <h3>پیام‌ های جدید</h3>
                    <ul>
                        <li>خوش آمدید</li>
                        <li><a href="..\rules.html">قوانین</a></li>
                    </ul>
                </div>
            </label>

            <label class="profile-wrapper" for="profileToggle">
                <div class="arrow">
                    <img id="arrdownimg" src="../icons/arrow-down.svg" alt="arrow">
                </div>
                <img id="profile" src="../icons/profile.svg" alt="profile">

                <div id="profileBox" class="popup-box" dir="rtl">
                    <h3>پروفایل کاربر</h3>
                    <ul>
                        <li><strong><?= htmlspecialchars($display_name) ?></strong></li>
                        <li><?= $role === 'employer' ? 'کارفرما / مدیر شرکت' : 'کارجو' ?></li>
                        <li>
                            <a href="../profile/profile.php">
                                <button class="detail">مشاهده جزئیات پروفایل</button>
                            </a>
                        </li>
                    </ul>
                </div>
            </label>
        </div>

        <div class="header-right">
            <div class="dash">
                <label class="dashbtn" for="sidebarToggle">
                    <img id="dashimg" src="..\icons\dashboard.svg" alt="dashboard">
                </label>
            </div>
            <div class="logo">
                <img src="..\icons\logo.webp" alt="logo">
            </div>
        </div>
    </div>

    <div id="wrap">
        <div id="content">
            <iframe
                id="contentFrame"
                name="contentFrame"
                src="..\home\home.html"
                style="width: 100%; height: 100%; border: none;"
            ></iframe>
        </div>

        <div id="sidebar">
            <ul dir="rtl">
                <li>
                    <a class="btn" href="..\home\home.html" target="contentFrame">
                        <img id="home" src="..\icons\home.svg" alt="home">
                        <p>صفحه اصلی</p>
                    </a>
                </li>
                <li>
                    <a class="btn" href="..\resume\resumefill.html" target="contentFrame">
                        <img id="listdash" src="..\icons\list-dash.svg" alt="resume">
                        <p>رزومه</p>
                    </a>
                </li>
                <li>
                    <a class="btn" href="..\agahi\agahi.php" target="contentFrame">
                        <img id="calendar" src="..\icons\calendar.svg" alt="ads">
                        <p>آگهی ها</p>
                    </a>
                </li>
                <li>
                    <a class="btn" href="..\natayej\natayej.php" target="contentFrame">
                        <img id="eye" src="..\icons\eye.svg" alt="results">
                        <p>نتایج</p>
                    </a>
                </li>
                <li>
                    <a class="btn a" href="..\login\login.html">
                        <img id="exit" src="..\icons\exit.svg" alt="logout">
                        <p>خروج</p>
                    </a>
                </li>                  
            </ul> 
        </div>
    </div>
</body>
</html>
