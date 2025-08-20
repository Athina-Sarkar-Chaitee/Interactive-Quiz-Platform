<?php
header('Content-Type: application/json');
include 'db.php';

// Get all exams
$sql = "SELECT exam_id, title, duration_minutes, created_at FROM Exam_T ORDER BY created_at DESC";
$result = $conn->query($sql);

$exams = [];

while($row = $result->fetch_assoc()) {
    // Count number of questions dynamically from Question_T table
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM Question_T WHERE exam_id = ?");
    $stmt->bind_param("i", $row['exam_id']);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $row['total_questions'] = $res['total'];
    $stmt->close();

    $exams[] = $row;
}

echo json_encode($exams);
$conn->close();
?>
