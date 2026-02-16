<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/vorod.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'jobseeker';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $full_name_input = trim($_POST['full_name'] ?? '');

    if (empty($email) || empty($full_name_input)) {
        $message = "<p style='color:red; text-align:center;'>لطفاً نام و ایمیل را پر کنید.</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<p style='color:red; text-align:center;'>ایمیل نامعتبر است.</p>";
    } else {

        $check_stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check_stmt->bind_param("si", $email, $user_id);
        $check_stmt->execute();
        $check_stmt->store_result();
        if ($check_stmt->num_rows > 0) {
            $message = "<p style='color:red; text-align:center;'>این ایمیل قبلاً استفاده شده است.</p>";
            $check_stmt->close();
        } else {
            $check_stmt->close();

            $update_stmt = $mysqli->prepare("UPDATE users SET email = ? WHERE id = ?");
            $update_stmt->bind_param("si", $email, $user_id);
            $update_stmt->execute();
            $update_stmt->close();

            if (!empty($password)) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $update_stmt = $mysqli->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update_stmt->bind_param("si", $password_hash, $user_id);
                $update_stmt->execute();
                $update_stmt->close();
            }

            if ($role === 'jobseeker') {
                $name_parts = explode(" ", $full_name_input);
                $first_name = implode(" ", array_slice($name_parts, 0, -1));
                $last_name = end($name_parts);

                if (count($name_parts) == 1) {
                    $first_name = $full_name_input;
                    $last_name = "";
                }

                $update_stmt = $mysqli->prepare("UPDATE users SET first_name = ?, last_name = ? WHERE id = ?");
                $update_stmt->bind_param("ssi", $first_name, $last_name, $user_id);
                $update_stmt->execute();
                $update_stmt->close();

            } elseif ($role === 'employer') {
                $update_stmt = $mysqli->prepare("UPDATE companies SET company_name = ? WHERE user_id = ?");
                $update_stmt->bind_param("si", $full_name_input, $user_id);
                $update_stmt->execute();
                $update_stmt->close();
            }

            $message = "<p style='color:green; text-align:center;'>تغییرات با موفقیت ذخیره شد! در حال بازگشت به داشبورد...</p>";
            
            if ($role === 'employer') {
                header("Refresh: 3; url=../karfarmadashboard/karfarmadashboard.php");
            } else {
                header("Refresh: 3; url=../dashboard/dashboard.php");
            }
            exit;
        }
    }
}

$stmt = $mysqli->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $email);
$stmt->fetch();
$stmt->close();

if ($role === 'jobseeker') {
    $stmt = $mysqli->prepare("SELECT education_level, major, province, city FROM users WHERE id = ?");
} else {
    $stmt = $mysqli->prepare("SELECT province, city FROM users WHERE id = ?");
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
if ($role === 'jobseeker') {
    $stmt->bind_result($education_level, $major, $province, $city);
} else {
    $stmt->bind_result($province, $city);
}
$stmt->fetch();
$stmt->close();

if ($role === 'employer') {
    $stmt = $mysqli->prepare("SELECT company_name FROM companies WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($company_name);
    $stmt->fetch();
    $stmt->close();

    $full_name = $company_name ?: "کارفرما";
    $job_title = "مدیر / موسس شرکت";
} else {
    $full_name = trim($first_name . " " . $last_name) ?: "کارجو";
    $job_title = "کارجو";
}

$profile_image = "";

if ($role === 'jobseeker') {
    $stmt = $mysqli->prepare("SELECT gender FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($gender);
    $stmt->fetch();
    $stmt->close();

    if ($gender === 'male') {
        $profile_image = "../icons/boy.png";
    } elseif ($gender === 'female') {
        $profile_image = "../icons/woman.png";
    } else {
        $profile_image = "../icons/work.png";
    }
} elseif ($role === 'employer') {
    $profile_image = "../icons/work.png";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پروفایل</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body dir="rtl">
    <div class="container">
        <div class="profile-card">
        <div class="profile-pic">
            <img src="<?= $profile_image ?>" alt="profile">
        </div>
            <div class="profile-details">
                <div class="intro">
                    <h2><?= htmlspecialchars($full_name) ?></h2>
                    <h4><?= htmlspecialchars($job_title) ?></h4>
                </div>
                <div class="contact-info">
                    <div class="row">
                        <div class="icon" id="content">
                            <?php
                            if ($role === 'jobseeker') {
                                $edu_text = [
                                    'highschool' => 'دیپلم',
                                    'bachelor' => 'کارشناسی',
                                    'master' => 'کارشناسی ارشد',
                                    'phd' => 'دکتری'
                                ];
                                $edu = $education_level ? $edu_text[$education_level] : 'نامشخص';
                                $major_display = $major ? " - " . htmlspecialchars($major) : "";
                                echo htmlspecialchars($edu . $major_display);
                            } else {
                                echo "کارفرما";
                            }
                            ?>
                        </div>
                        
                        <div class="icon" id="content1">
                            <?php
                            echo htmlspecialchars($province . "، " . $city);
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?= $message ?>

        <form method="POST">
            <div class="header">
                <h1 style="font-family: 'MyFont', serif;">تنظیمات عمومی</h1>
            </div>
            <div class="spec">
                <div class="form-group">
                    <label for="">نام کاربری</label>
                    <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($full_name) ?>" required>
                </div>
                <div class="form-group">
                    <label for="">ایمیل</label>
                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($email) ?>" required>
                </div>
                <div class="form-group">
                    <label for="">رمز عبور جدید (در صورتی که می‌خواهید تغییر دهید)</label>
                    <input type="password" class="form-control" name="password" placeholder="رمز جدید وارد کنید">
                </div>

                <button type="submit" class="btn">ثبت تغییرات</button>
            </div>
        </form>
    </div>
</body>
</html>