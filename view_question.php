<?php
header('Content-Type: application/json');
include 'db.php';

$examId = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;

// Get exam title
$stmt = $conn->prepare("SELECT title FROM Exam_T WHERE exam_id = ?");
$stmt->bind_param("i", $examId);
$stmt->execute();
$result = $stmt->get_result();
$exam = $result->fetch_assoc();
$examTitle = $exam ? $exam['title'] : 'Unknown Exam';

// Get questions
$stmt = $conn->prepare("SELECT question_text, option_a, option_b, option_c, option_d, correct_option FROM Question_T WHERE exam_id = ?");
$stmt->bind_param("i", $examId);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}

echo json_encode([
    'exam_title' => $examTitle,
    'questions' => $questions
]);
?>
