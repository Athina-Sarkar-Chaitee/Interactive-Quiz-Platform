<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

// Check if student is logged in
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'student') {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$student_email = $_SESSION['email'];

// Query: Get exam title and score for the logged-in student
$sql = "SELECT e.title AS exam_name, r.score AS marks
        FROM Result_T r
        JOIN Exam_T e ON r.exam_id = e.exam_id
        WHERE r.student_mail = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_email);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'exam_name' => $row['exam_name'],
        'marks' => (int)$row['marks']
    ];
}

$stmt->close();
$conn->close();

// Return JSON data
echo json_encode($data);
?>
