<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'student') {
    header('Location: login.html');
    exit();
}

$student_email = $_SESSION['email'];
$exam_id = intval($_POST['exam_id'] ?? 0);
$answers = $_POST['answers'] ?? [];

if ($exam_id <= 0 || empty($answers)) {
    die("Invalid submission.");
}

$score = 0;

// Calculate score
foreach ($answers as $question_id => $selected) {
    $stmt = $conn->prepare("SELECT correct_option FROM Question_T WHERE question_id = ? AND exam_id = ?");
    $stmt->bind_param("ii", $question_id, $exam_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row && strtoupper($selected) === strtoupper($row['correct_option'])) {
        $score++;
    }
    $stmt->close();
}

// Insert result
$stmt = $conn->prepare("INSERT INTO Result_T (student_mail, exam_id, score) VALUES (?, ?, ?)");
$stmt->bind_param("sii", $student_email, $exam_id, $score);

$success = $stmt->execute();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Exam Submitted</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 text-center">
    <?php if ($success): ?>
        <h2 class="text-success">✅ Exam Submitted Successfully!</h2>
        <p>Your score: <strong><?= $score ?></strong></p>
    <?php else: ?>
        <h2 class="text-danger">❌ Failed to save your exam.</h2>
    <?php endif; ?>
    <a href="student_dash.php" class="btn btn-primary mt-3">Go to Dashboard</a>
</div>
</body>
</html>
