<?php
header('Content-Type: application/json');
include 'db.php';

$students = 0;
$teachers = 0;
$quizzes = 0;

// Total students
$studentQuery = "SELECT COUNT(*) AS total FROM User_T WHERE role = 'student'";
$result = mysqli_query($conn, $studentQuery);
if ($row = mysqli_fetch_assoc($result)) {
  $students = $row['total'];
}

// Total teachers
$teacherQuery = "SELECT COUNT(*) AS total FROM User_T WHERE role = 'teacher'";
$result = mysqli_query($conn, $teacherQuery);
if ($row = mysqli_fetch_assoc($result)) {
  $teachers = $row['total'];
}

// Total quizzes
$quizQuery = "SELECT COUNT(*) AS total FROM Exam_T";
$result = mysqli_query($conn, $quizQuery);
if ($row = mysqli_fetch_assoc($result)) {
  $quizzes = $row['total'];
}

echo json_encode([
  'students' => $students,
  'teachers' => $teachers,
  'quizzes' => $quizzes
]);
?>
