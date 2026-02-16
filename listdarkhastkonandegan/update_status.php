<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['role'] === 'employer') {
    $app_id = (int)$_POST['app_id'];
    $status = $_POST['status'];

    $stmt = $mysqli->prepare("UPDATE job_applications SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $app_id);
    $stmt->execute();
    $stmt->close();

    header("Location: listdarkhastkonandegan.php");
    exit;
}
?>