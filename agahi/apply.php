<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    die("فقط کارجویان می‌توانند رزومه ارسال کنند. لطفاً وارد شوید.");
}

 $job_id = $_GET['job_id'] ?? 0;
 $job_id = (int)$job_id;

if ($job_id <= 0) {
    die("آگهی نامعتبر است.");
}

 $jobseeker_id = $_SESSION['user_id'];

 $check_job = $mysqli->prepare("SELECT title, company_name FROM job_ads WHERE id = ?");
 $check_job->bind_param("i", $job_id);
 $check_job->execute();
 $check_job->bind_result($job_title, $company_name);
if (!$check_job->fetch()) {
    $check_job->close();
    die("آگهی مورد نظر یافت نشد.");
}
 $check_job->close();

 $check_app = $mysqli->prepare("SELECT 1 FROM job_applications WHERE job_ad_id = ? AND jobseeker_id = ?");
 $check_app->bind_param("ii", $job_id, $jobseeker_id);
 $check_app->execute();
 $check_app->store_result();
if ($check_app->num_rows > 0) {
    $check_app->close();
    header("Location: agahi.php?msg=already_applied");
    exit;
}
 $check_app->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
        $error = "لطفاً یک فایل رزومه انتخاب کنید.";
    } else {
        $file = $_FILES['resume'];
        
        $allowed_types = [
            'application/pdf', 
            'application/msword', 
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' // برای فایل‌های .docx جدید
        ];
        
        $max_size = 5 * 1024 * 1024; 

        if (!in_array($file['type'], $allowed_types)) {
            $error = "فرمت فایل نامعتبر است. فقط PDF و Word مجاز هستند.";
        } elseif ($file['size'] > $max_size) {
            $error = "حجم فایل حداکثر ۵ مگابایت باشد.";
        } else {
            
           
            $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            $filename = 'resume_' . $jobseeker_id . '_' . $job_id . '_' . time() . '.' . $file_extension;
            $upload_path = '../uploads/resumes/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                
                $stmt = $mysqli->prepare("
                    INSERT INTO job_applications (job_ad_id, jobseeker_id, resume_path)
                    VALUES (?, ?, ?)
                ");
                $db_path = 'uploads/resumes/' . $filename;
                $stmt->bind_param("iis", $job_id, $jobseeker_id, $db_path);

                if ($stmt->execute()) {
                    $stmt->close();
                    header("Location: agahi.php?success=1");
                    exit;
                } else {
                    unlink($upload_path); 
                    $error = "خطا در ثبت درخواست.";
                }
            } else {
                $error = "خطا در آپلود فایل.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ارسال رزومه</title>
    <style>
        body { font-family: Tahoma; background: rgb(53, 39, 99); color: #333; padding: 50px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        h2 { color: #3498db; text-align: center; }
        .info { background: #f0f8ff; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .error { color: red; text-align: center; }
        input[type="file"] { padding: 10px; width: 100%; margin: 20px 0; }
        button { background: #3498db; color: white; padding: 12px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        button:hover { background: #2980b9; }
        a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>ارسال رزومه برای آگهی</h2>
        <div class="info">
            <p><strong>موقعیت شغلی:</strong> <?= htmlspecialchars($job_title) ?></p>
            <p><strong>شرکت:</strong> <?= htmlspecialchars($company_name) ?></p>
        </div>

        <?php if (isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>فایل رزومه خود را انتخاب کنید (PDF یا Word، حداکثر ۵ مگابایت):</label>
            <input type="file" name="resume" accept=".pdf, .doc, .docx" required>

            <button type="submit">ارسال رزومه</button>
        </form>

        <p style="text-align:center; margin-top:20px;">
            <a href="agahi.php">← بازگشت به لیست آگهی‌ها</a>
        </p>
    </div>
</body>
</html>