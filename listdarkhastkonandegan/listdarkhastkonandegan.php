<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    die("دسترسی غیرمجاز. فقط کارفرمایان می‌توانند این صفحه را ببینند.");
}

$employer_id = $_SESSION['user_id'];

$success_msg = isset($_GET['updated']) ? "وضعیت با موفقیت به‌روزرسانی شد!" : "";

$stmt = $mysqli->prepare("
    SELECT ja.id AS job_ad_id, ja.title, ja.company_name
    FROM job_ads ja
    WHERE ja.employer_id = ?
    ORDER BY ja.created_at DESC
");
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$jobs_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لیست درخواست‌کنندگان</title>
    <link rel="stylesheet" href="listdarkhastkonandegan.css">
</head>
<body>
    <div class="container">
        <h1>لیست درخواست‌کنندگان آگهی‌های شما</h1>

        <?php if ($success_msg): ?>
            <p class="success-msg"><?= $success_msg ?></p>
        <?php endif; ?>

        <?php if ($jobs_result->num_rows === 0): ?>
            <p class="no-content">شما هنوز آگهی شغلی ثبت نکرده‌اید.</p>
        <?php else: ?>
            <?php while ($job = $jobs_result->fetch_assoc()): ?>
                <div class="job-section">
                    <h2 class="job-title">
                        <?= htmlspecialchars($job['title']) ?> 
                        <small>(<?= htmlspecialchars($job['company_name']) ?>)</small>
                    </h2>

                    <?php
                    $app_stmt = $mysqli->prepare("
                        SELECT 
                            u.id AS user_id,
                            u.first_name,
                            u.last_name,
                            ja.status,
                            ja.applied_at,
                            ja.resume_path,
                            ja.id AS app_id
                        FROM job_applications ja
                        JOIN users u ON ja.jobseeker_id = u.id
                        WHERE ja.job_ad_id = ?
                        ORDER BY ja.applied_at DESC
                    ");
                    $app_stmt->bind_param("i", $job['job_ad_id']);
                    $app_stmt->execute();
                    $apps_result = $app_stmt->get_result();
                    ?>

                    <?php if ($apps_result->num_rows === 0): ?>
                        <p class="no-apps">هنوز درخواستی برای این آگهی دریافت نشده است.</p>
                        <?php else: ?>
                            <div class="table-wrapper">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>نام کارجو</th>
                                            <th>تاریخ درخواست</th>
                                            <th>وضعیت</th>
                                            <th>رزومه</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($app = $apps_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($app['first_name'] . ' ' . $app['last_name']) ?></td>
                                        <td><?= date('Y/m/d H:i', strtotime($app['applied_at'])) ?></td>
                                        <td>
                                            <form method="POST" action="update_status.php" class="status-form">
                                                <input type="hidden" name="app_id" value="<?= $app['app_id'] ?>">
                                                <select name="status">
                                                    <option value="pending" <?= $app['status'] === 'pending' ? 'selected' : '' ?>>در انتظار بررسی</option>
                                                    <option value="reviewed" <?= $app['status'] === 'reviewed' ? 'selected' : '' ?>>بررسی شده</option>
                                                    <option value="accepted" <?= $app['status'] === 'accepted' ? 'selected' : '' ?>>پذیرفته شده</option>
                                                    <option value="rejected" <?= $app['status'] === 'rejected' ? 'selected' : '' ?>>رد شده</option>
                                                </select>
                                                <button type="submit">به‌روزرسانی</button>
                                            </form>
                                        </td>
                                        <td>
                                            <?php if ($app['resume_path']): ?>
                                                <a href="../<?= htmlspecialchars($app['resume_path']) ?>" target="_blank" class="download-btn">دانلود رزومه</a>
                                            <?php else: ?>
                                                <span class="no-resume">رزومه آپلود نشده</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a style="text-decoration: none" href="../chat.php?job_id=<?= $job['job_ad_id'] ?>&employer_id=<?= $app['user_id'] ?>">
                                                 گفتگو💬
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    <?php $app_stmt->close(); ?>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
        <?php $stmt->close(); ?>
    </div>
</body>
</html>