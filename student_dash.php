<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'student') {
    header('Location: login.html');
    exit();
}

include 'db.php';

$student_email = $_SESSION['email'];

// Total Tests Taken
$stmt1 = $conn->prepare("SELECT COUNT(*) AS total_tests FROM Result_T WHERE student_mail = ?");
$stmt1->bind_param("s", $student_email);
$stmt1->execute();
$result1 = $stmt1->get_result();
$total_tests = $result1->fetch_assoc()['total_tests'];
$stmt1->close();

// Total Exams Available
$stmt2 = $conn->prepare("SELECT COUNT(*) AS total_exams FROM Exam_T");
$stmt2->execute();
$result2 = $stmt2->get_result();
$total_exams = $result2->fetch_assoc()['total_exams'];
$stmt2->close();

// Marks per Exam (for the student)
$stmt3 = $conn->prepare("
    SELECT e.title AS exam_name, r.score AS marks
    FROM Result_T r
    JOIN Exam_T e ON r.exam_id = e.exam_id
    WHERE r.student_mail = ?
");
$stmt3->bind_param("s", $student_email);
$stmt3->execute();
$result3 = $stmt3->get_result();

$marks_data = [];
while ($row = $result3->fetch_assoc()) {
    $marks_data[] = [
        'exam_name' => $row['exam_name'],
        'marks' => (int)$row['marks']
    ];
}
$stmt3->close();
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
        <li class="nav-item"><a class="nav-link active" href="student_dash.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="student_view_test.php"><i class="bi bi-journal-text me-2"></i>View Test</a></li>
        <li class="nav-item"><a class="nav-link" href="student_view_results.php"><i class="bi bi-bar-chart-line-fill me-2"></i>View Results</a></li>
        <li class="nav-item"><a class="nav-link" href="student_profile.php"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="login.html"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
        
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="content mt-4 container">
  <div class="row mb-4">
    <div class="col-md-5">
      <div class="card stat-box" id="testCard">
        <div class="card-body text-white">
          <h5 class="card-title">Total Tests Taken</h5>
          <p class="card-text fs-4"><?= $total_tests ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-5">
      <div class="card stat-box" id="examCard">
        <div class="card-body text-white">
          <h5 class="card-title">Total Exams Available</h5>
          <p class="card-text fs-4"><?= $total_exams ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Column Chart -->
  <div class="row">
    <div class="col-lg-10 col-md-8">
      <div class="card stat-box">
        <div class="card-body">
          <h5 class="card-title">Marks per Exam</h5>
          <div class="chart-container">
            <canvas id="studentMarksChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap & Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const testColor = "#2196F3";     // blue
  const examColor = "#4CAF50";      // green
  const marksColor = "#FF5722";     // red

  document.getElementById('testCard').style.backgroundColor = testColor;
  document.getElementById('examCard').style.backgroundColor = examColor;

  // Marks per Exam data
  const marksData = <?= json_encode($marks_data) ?>;
  const examNames = marksData.map(item => item.exam_name);
  const marks = marksData.map(item => item.marks);

  const ctx = document.getElementById('studentMarksChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: examNames,
      datasets: [{
        label: 'Marks',
        data: marks,
        backgroundColor: marksColor
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { stepSize: 1 },
          title: { display: true, text: 'Marks' }
        },
        x: { title: { display: true, text: 'Exam Name' } }
      }
    }
  });
</script>
</body>
</html>
