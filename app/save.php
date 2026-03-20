<?php
include 'config.php';

$student_name = $_POST['student_name'];
$roll_no = $_POST['roll_no'];
$subject1 = $_POST['subject1'];
$marks1 = (int)$_POST['marks1'];
$subject2 = $_POST['subject2'];
$marks2 = (int)$_POST['marks2'];
$subject3 = $_POST['subject3'];
$marks3 = (int)$_POST['marks3'];

$total = $marks1 + $marks2 + $marks3;
$average = $total / 3;

if ($average >= 90) {
    $grade = 'A+';
} elseif ($average >= 80) {
    $grade = 'A';
} elseif ($average >= 70) {
    $grade = 'B';
} else {
    $grade = 'C';
}

$stmt = $conn->prepare("INSERT INTO students (student_name, roll_no, subject1, marks1, subject2, marks2, subject3, marks3, total, average, grade) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssisisiids", $student_name, $roll_no, $subject1, $marks1, $subject2, $marks2, $subject3, $marks3, $total, $average, $grade);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>
