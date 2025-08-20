<?php
include 'db.php';

$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;

$sql = "SELECT q.*, e.title 
        FROM Question_T q 
        LEFT JOIN Exam_T e ON q.exam_id = e.exam_id 
        WHERE q.exam_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
while($row = $result->fetch_assoc()) {
    $questions[] = $row;
}

header('Content-Type: application/json');
echo json_encode($questions);
?>
