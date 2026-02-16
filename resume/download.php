<?php
require_once '../config.php';

 $id = isset($_GET['id']) ? $_GET['id'] : 0;

 $stmt = $mysqli->prepare("SELECT * FROM resumes WHERE id = ?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $result = $stmt->get_result();
 $resume = $result->fetch_assoc();

if (!$resume) {
    die("رزومه‌ای یافت نشد");
}

header("Content-type: application/msword");
header("Content-Disposition: attachment; filename=resume_{$resume['id']}.doc");
header("Pragma: no-cache");
header("Expires: 0");

echo '
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>رزومه</title>
    <style>
        body {
            font-family: "Tahoma", "Arial", sans-serif;
            direction: rtl;
            font-size: 14px;
        }
        h1 {
            color: #2c3e50;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
        }
        h2 {
            color: #2980b9;
            margin-top: 20px;
            border-bottom: 1px dashed #aaa;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        td {
            padding: 5px;
            vertical-align: top;
        }
        .label {
            font-weight: bold;
            width: 150px;
            color: #555;
        }
        ul {
            margin: 0;
            padding-right: 20px;
        }
    </style>

</head>
<body>

    <h1 align="center">' . htmlspecialchars($resume['name']) . '</h1>
    <p align="center">تاریخ تولد: ' . htmlspecialchars($resume['birthdate']). '</p>

    <h2>آدرس</h2>
    <p>' . nl2br(htmlspecialchars($resume['address'])) . '</p>

    <h2>اطلاعات تماس</h2>
    <table>
        <tr>
            <td class="label">شماره تماس:</td>
            <td>' . htmlspecialchars($resume['phone']) . '</td>
        </tr>
        <tr>
            <td class="label">ایمیل:</td>
            <td>' . htmlspecialchars($resume['email']) . '</td>
        </tr>
    </table>

    <h2>خلاصه حرفه‌ای</h2>
    <p>' . nl2br(htmlspecialchars($resume['summary'])) . '</p>

    <h2>مهارت‌ها</h2>
    <ul>';
        for ($i = 1; $i <= 5; $i++) {
            $skill = $resume['skill' . $i];
            if (isset($resume['skill' . $i]) && !empty($skill)) {
                echo '<li>' . htmlspecialchars($skill) . '</li>';
            }
        }
echo '   </ul>

    <h2>سوابق تحصیلی</h2>
    <ul>';
        for ($i = 1; $i <= 3; $i++) {
            $edu = $resume['edu' . $i];
            if (isset($resume['edu' . $i]) && !empty($edu)) {
                echo '<li>' . htmlspecialchars($edu) . '</li>';
            }
        }
echo '   </ul>

    <h2>سوابق شغلی</h2>
    <ul>';
        for ($i = 1; $i <= 3; $i++) {
            $job = $resume['job' . $i];
            if (isset($resume['job' . $i]) && !empty($job)) {
                echo '<li>' . htmlspecialchars($job) . '</li>';
            }
        }
echo '   </ul>

    <h2>دوره ها</h2>
        <ul>';
            for ($i = 1; $i <= 3; $i++) {
                $course = $resume['course' . $i];
                if (isset($resume['course' . $i]) && !empty($course)) {
                    echo '<li>' . htmlspecialchars($course) . '</li>';
                }
            }
    echo '   </ul>
    
    <h2>پروژه‌ها</h2>
    <ul>';
        for ($i = 1; $i <= 3; $i++) {
            $project = $resume['project' . $i];
            if (isset($resume['project' . $i]) && !empty($project)) {
                echo '<li>' . htmlspecialchars($project) . '</li>';
            }
        }
echo '   </ul>

    <h2>زبان ها</h2>
        <ul>';
            for ($i = 1; $i <= 3; $i++) {
                $lang = $resume['lang' . $i];
                if (isset($resume['lang' . $i]) && !empty($lang)) {
                    echo '<li>' . htmlspecialchars($lang) . '</li>';
                }
            }
echo '   </ul>

    <h2>افتخارات</h2>
        <ul>';
            for ($i = 1; $i <= 3; $i++) {
                $honor = $resume['honor' . $i];
                if (isset($resume['honor' . $i]) && !empty($honor)) {
                    echo '<li>' . htmlspecialchars($honor) . '</li>';
                }
            }
    echo '   </ul>

</body>
</html>
';

exit;
?>