<?php
require_once '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $birthdate = $_POST['birthdate'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $summary = $_POST['summary'];

    $skill1 = $_POST['skill1'];
    $skill2 = $_POST['skill2'];
    $skill3 = $_POST['skill3'];
    $skill4 = $_POST['skill4'];
    $skill5 = $_POST['skill5'];

    $edu1 = $_POST['edu1'];
    $edu2 = $_POST['edu2'];
    $edu3 = $_POST['edu3'];

    $job1 = $_POST['job1'];
    $job2 = $_POST['job2'];
    $job3 = $_POST['job3'];

    $course1 = $_POST['course1'];
    $course2 = $_POST['course2'];
    $course3 = $_POST['course3'];

    $project1 = $_POST['project1'];
    $project2 = $_POST['project2'];
    $project3 = $_POST['project3'];

    $lang1 = $_POST['lang1'];
    $lang2 = $_POST['lang2'];

    $honor1 = $_POST['honor1'];
    $honor2 = $_POST['honor2'];

    $stmt = $mysqli->prepare("
        INSERT INTO resumes 
        (name, birthdate, email, phone, address, summary,
        skill1, skill2, skill3, skill4, skill5,
        edu1, edu2, edu3,
        job1, job2, job3,
        course1, course2, course3,
        project1, project2, project3,
        lang1, lang2,
        honor1, honor2)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "sssssssssssssssssssssssssss",
        $name, $birthdate, $email, $phone, $address, $summary,
        $skill1, $skill2, $skill3, $skill4, $skill5,
        $edu1, $edu2, $edu3,
        $job1, $job2, $job3,
        $course1, $course2, $course3,
        $project1, $project2, $project3,
        $lang1, $lang2,
        $honor1, $honor2
    );

    if ($stmt->execute()) {
    $last_id = $mysqli->insert_id;
    header("Location: show_resume.php?id=" . $last_id);
    exit;
} 


    $stmt->close();
    $mysqli->close();
}
?>
