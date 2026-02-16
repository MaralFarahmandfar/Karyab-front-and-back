<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("لطفاً وارد حساب کاربری شوید.");
}

$user_id = $_SESSION['user_id'];
$job_id = (int)$_GET['job_id'];
$other_user = (int)$_GET['employer_id']; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = trim($_POST['message']);

    if ($msg !== '') {
        $stmt = $mysqli->prepare("
            INSERT INTO messages (job_ad_id, sender_id, receiver_id, message)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiis", $job_id, $user_id, $other_user, $msg);
        $stmt->execute();

        header("Location: chat.php?job_id=$job_id&employer_id=$other_user");
        exit;
    }
}

$stmt = $mysqli->prepare("
    SELECT m.message, m.sender_id, m.created_at, u.first_name
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.job_ad_id = ?
    ORDER BY m.created_at ASC
");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$messages = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>چت</title>
    <style>
        body{background:#fff}
        .chat-box {width:700px ;margin:auto}
        .msg {padding:8px ;margin-bottom: 5px ;border-radius:5px ;width: 690px}
        .me {background:#dff9fb}
        .other {background:#f1f2f6}
        textarea {width: 700px}
        @media (max-width: 768px) {
            .chat-box, .msg {width:250px ;margin:auto ;margin-bottom: 5px}
            textarea {width:260px ;margin:auto}
        }
    </style>
</head>
<body>

<div class="chat-box">
    <h2>گفتگو</h2>

    <?php while ($m = $messages->fetch_assoc()): ?>
        <div class="msg <?= $m['sender_id']==$user_id ? 'me' : 'other' ?>">
            <strong><?= htmlspecialchars($m['first_name']) ?>:</strong>
            <?= htmlspecialchars($m['message']) ?>
            <small>(<?= $m['created_at'] ?>)</small>
        </div>
    <?php endwhile; ?>

    <form method="POST">
        <textarea name="message" required></textarea><br>
        <button type="submit">ارسال</button>
    </form>
</div>

</body>
</html>
