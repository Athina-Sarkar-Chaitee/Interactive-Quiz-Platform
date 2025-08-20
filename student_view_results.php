<?php
session_start();
include 'db.php';

// Fetch all students' test results
$sql = "SELECT 
        r.result_id,
        r.student_mail,
        u.name AS student_name,
        e.title AS exam_title,
        r.score,
        r.submitted_at
        FROM Result_T r
        JOIN Exam_T e ON r.exam_id = e.exam_id
        JOIN User_T u ON r.student_mail = u.email
        ORDER BY r.submitted_at DESC";

$result = $conn->query($sql);

$results = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Students Test Results</title>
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
        <li class="nav-item"><a class="nav-link" href="student_dash.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="student_view_test.php"><i class="bi bi-journal-text me-2"></i>View Test</a></li>
        <li class="nav-item"><a class="nav-link active" href="view_results.php"><i class="bi bi-bar-chart-line-fill me-2"></i>View Results</a></li>
        <li class="nav-item"><a class="nav-link" href="student_profile.php"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="login.html"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container mt-4">
  <h2 class="mb-4">All Students Test Results</h2>
  <div class="table-responsive">
    <table class="table table-bordered align-middle text-center">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Student Name</th>
          <th>Quiz Title</th>
          <th>Score</th>
          <th>Submitted At</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($results)): ?>
            <?php foreach ($results as $res): ?>
                <tr>
                  <td><?= htmlspecialchars($res['result_id']) ?></td>
                  <td><?= htmlspecialchars($res['student_name']) ?></td>
                  <td><?= htmlspecialchars($res['exam_title']) ?></td>
                  <td><?= htmlspecialchars($res['score']) ?></td>
                  <td><?= htmlspecialchars($res['submitted_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
              <td colspan="5" class="text-center">No results found.</td>
            </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
