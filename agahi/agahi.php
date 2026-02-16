<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <title>سامانه آگهی‌های شغلی</title>
    <link rel="stylesheet" href="agahi.css">
</head>
<body>
    <header class="header">
        <h1>سامانه آگهی‌های شغلی</h1>
        <h3>بهترین فرصت‌ها برای ورود به دنیای حرفه‌ای</h3>
    </header>

        <div class="job-list-container">
        <h1>آگهی‌های شغلی</h1>
        <div class="job-list" id="jobList">
            <div class="job-list" id="jobList">
                <?php

                require_once '../config.php'; 

                if (isset($_GET['success'])) {
                    echo "<p style='text-align:center; color:green; font-size:18px;'>درخواست شما با موفقیت ارسال شد!</p>";
                }
                if (isset($_GET['msg']) && $_GET['msg'] === 'already_applied') {
                    echo "<p style='text-align:center; color:#e67e22; font-size:18px;'>شما قبلاً برای این آگهی درخواست داده‌اید.</p>";
                }

                $jobseeker_id = isset($_SESSION['user_id']) && $_SESSION['role'] === 'jobseeker' ? $_SESSION['user_id'] : null;

                $stmt = $mysqli->prepare("
                    SELECT id, title, company_name, salary, benefits, skills, employer_id
                    FROM job_ads                 
                    ORDER BY created_at DESC
                ");
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows === 0) {
                    echo "<p style='text-align:center; font-size:20px; direction:rtl;'>هنوز آگهی شغلی ثبت نشده است.</p>";
                } else {
                    while ($row = $result->fetch_assoc()) {
                        $job_id = $row['id'];
                        $salary_text = $row['salary'] ? number_format($row['salary']) . " تومان" : "توافقی";
                        $benefits_text = $row['benefits'] ?: "مشخص نشده";
                        $skills_text = $row['skills'] ?: "مشخص نشده";

                        $already_applied = false;
                        if ($jobseeker_id) {
                            $check_stmt = $mysqli->prepare("SELECT 1 FROM job_applications WHERE job_ad_id = ? AND jobseeker_id = ?");
                            $check_stmt->bind_param("ii", $job_id, $jobseeker_id);
                            $check_stmt->execute();
                            $check_stmt->store_result();
                            $already_applied = $check_stmt->num_rows > 0;
                            $check_stmt->close();
                        }

                        echo '
                        <div class="job-ad">
                            <h3>' . htmlspecialchars($row['title']) . '</h3>
                            <p><strong>شرکت:</strong> ' . htmlspecialchars($row['company_name']) . '</p>
                            <p><strong>حقوق:</strong> ' . $salary_text . '</p>
                            <p><strong>مزایا:</strong> ' . htmlspecialchars($benefits_text) . '</p>
                            <p><strong>مهارت‌ها:</strong> ' . htmlspecialchars($skills_text) . '</p>';

                        if ($jobseeker_id) {
                            if ($already_applied) {
                                echo '<button style="background-color:#95a5a6; cursor:not-allowed;" disabled>درخواست ارسال شده</button>';
                            } else {
                                echo '<a style="text-decoration: none;" href="apply.php?job_id=' . $job_id . '">
                               <button style="background-color:#3498db;">ارسال رزومه</button>
                               </a>';
                            }
                            echo '
                            <a href="../chat.php?job_id=' . $job_id . '&employer_id=' . $row['employer_id'] . '">
                                <button style="background:#2ecc71;">چت با کارفرما</button>
                            </a>';
 
                        } echo '</div>';
                        
                    }
                }
                $stmt->close();
                ?>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 1404 سامانه آگهی‌های شغلی | همه حقوق محفوظ است.</p>
    </div>

</body>
</html>