<?php
require_once '../config.php';

$id = $_GET['id'];

$stmt = $mysqli->prepare("SELECT * FROM resumes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$resume = $result->fetch_assoc();

if (!$resume) {
    die("رزومه‌ای پیدا نشد");
}
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>مشاهده رزومه</title>
    <link rel="stylesheet" href="resumefill.css">
</head>
<body dir="rtl">

<div class="form-container">
    <h1>رزومه ثبت‌شده شما</h1>

    <form>

        <label>نام و نام خانوادگی:</label>
        <input type="text" value="<?= htmlspecialchars($resume['name']) ?>" readonly>

        <label>تاریخ تولد:</label>
        <input type="date" value="<?= $resume['birthdate'] ?>" readonly>

        <label>ایمیل:</label>
        <input type="email" value="<?= htmlspecialchars($resume['email']) ?>" readonly>

        <label>شماره تماس:</label>
        <input type="text" value="<?= htmlspecialchars($resume['phone']) ?>" readonly>

        <label>آدرس:</label>
        <input type="text" value="<?= htmlspecialchars($resume['address']) ?>" readonly>

        <label>خلاصه حرفه‌ای:</label>
        <textarea readonly><?= htmlspecialchars($resume['summary']) ?></textarea>

        <label>مهارت‌ها:</label>
        <input type="text" value="<?= $resume['skill1'] ?>" readonly>
        <input type="text" value="<?= $resume['skill2'] ?>" readonly>
        <input type="text" value="<?= $resume['skill3'] ?>" readonly>
        <input type="text" value="<?= $resume['skill4'] ?>" readonly>
        <input type="text" value="<?= $resume['skill5'] ?>" readonly>

        <label>سوابق تحصیلی:</label>
        <input type="text" value="<?= $resume['edu1'] ?>" readonly>
        <input type="text" value="<?= $resume['edu2'] ?>" readonly>
        <input type="text" value="<?= $resume['edu3'] ?>" readonly>

        <label>سوابق شغلی:</label>
        <input type="text" value="<?= $resume['job1'] ?>" readonly>
        <input type="text" value="<?= $resume['job2'] ?>" readonly>
        <input type="text" value="<?= $resume['job3'] ?>" readonly>

        <label>دوره‌ها:</label>
        <input type="text" value="<?= $resume['course1'] ?>" readonly>
        <input type="text" value="<?= $resume['course2'] ?>" readonly>
        <input type="text" value="<?= $resume['course3'] ?>" readonly>

        <label>پروژه‌ها:</label>
        <input type="text" value="<?= $resume['project1'] ?>" readonly>
        <input type="text" value="<?= $resume['project2'] ?>" readonly>
        <input type="text" value="<?= $resume['project3'] ?>" readonly>

        <label>زبان‌ها:</label>
        <input type="text" value="<?= $resume['lang1'] ?>" readonly>
        <input type="text" value="<?= $resume['lang2'] ?>" readonly>

        <label>افتخارات:</label>
        <input type="text" value="<?= $resume['honor1'] ?>" readonly>
        <input type="text" value="<?= $resume['honor2'] ?>" readonly>

        <a href="download.php?id=<?= $resume['id'] ?>" class="btn-download">دانلود فایل</a>
    </form>
</div>

</body>
</html>

