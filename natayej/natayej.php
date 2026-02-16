<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    die("دسترسی غیرمجاز. فقط کارجویان می‌توانند این صفحه را ببینند.");
}

$jobseeker_id = $_SESSION['user_id'];

$stmt = $mysqli->prepare("
    SELECT 
        ja.id AS app_id,
        ja.status,
        ja.applied_at,
        ja.resume_path,
        j.title AS job_title,
        j.company_name
    FROM job_applications ja
    JOIN job_ads j ON ja.job_ad_id = j.id
    WHERE ja.jobseeker_id = ?
    ORDER BY ja.applied_at DESC
");
$stmt->bind_param("i", $jobseeker_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتایج درخواست‌های شغلی</title>
    <link rel="stylesheet" href="natayej.css">
</head>
<body>
    <div class="container">
        <h1>وضعیت درخواست‌های شغلی شما</h1>

        <?php if ($result->num_rows === 0): ?>
            <div class="no-apps">
                <p>شما هنوز برای هیچ آگهی شغلی درخواست ارسال نکرده‌اید.</p>
                <p><a href="../agahi/agahi.php" class="browse-link">مشاهده آگهی‌های شغلی</a></p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>عنوان شغلی</th>
                        <th>شرکت</th>
                        <th>تاریخ ارسال</th>
                        <th>وضعیت</th>
                        <th>رزومه ارسالی</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="job-title"><?= htmlspecialchars($row['job_title']) ?></td>
                            <td><?= htmlspecialchars($row['company_name']) ?></td>
                            <td><?= date('Y/m/d H:i', strtotime($row['applied_at'])) ?></td>
                            <td class="status status-<?= $row['status'] ?>">
                                <?php
                                $status_text = [
                                    'pending'  => 'در انتظار بررسی',
                                    'reviewed' => 'بررسی شده',
                                    'accepted' => 'پذیرفته شده',
                                    'rejected' => 'رد شده'
                                ];
                                echo $status_text[$row['status']] ?? 'نامشخص';
                                ?>
                            </td>
                            <td>
                                <?php if ($row['resume_path']): ?>
                                    <a href="../<?= htmlspecialchars($row['resume_path']) ?>" target="_blank" class="download-btn">
                                        دانلود رزومه
                                    </a>
                                <?php else: ?>
                                    <span class="no-resume">رزومه آپلود نشده</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php $stmt->close(); ?>
    </div>
</body>
</html>