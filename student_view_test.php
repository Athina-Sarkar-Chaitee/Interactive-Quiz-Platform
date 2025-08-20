<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'student') {
    header('Location: login.html');
    exit();
}

$student_email = $_SESSION['email'];

$sql = "SELECT exam_id, title, duration_minutes, created_at FROM Exam_T ORDER BY created_at DESC";
$result = $conn->query($sql);

$exams = [];
while ($row = $result->fetch_assoc()) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM Question_T WHERE exam_id = ?");
    $stmt->bind_param("i", $row['exam_id']);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $row['total_questions'] = $res['total'];
    $stmt->close();

    $exams[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="student.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Student Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link " href="student_dash.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link active" href="student_view_test.php"><i class="bi bi-journal-text me-2"></i>View Test</a></li>
        <li class="nav-item"><a class="nav-link " href="student_view_results.php"><i class="bi bi-bar-chart-line-fill me-2"></i>View Results</a></li>
        <li class="nav-item"><a class="nav-link" href="student_profile.php"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="login.html"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
      </ul>
    </div>
  </div>
</nav>


<div class="container mt-4">
    <h2>Available Exams</h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Exam ID</th>
                <th>Title</th>
                <th>Questions</th>
                <th>Duration (minutes)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($exams as $exam): ?>
            <tr>
                <td><?= $exam['exam_id'] ?></td>
                <td><?= htmlspecialchars($exam['title']) ?></td>
                <td><?= $exam['total_questions'] ?></td>
                <td><?= $exam['duration_minutes'] ?></td>
                <td>
                    <a href="give_exam.php?exam_id=<?= $exam['exam_id'] ?>" class="btn btn-primary">Give Exam</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
