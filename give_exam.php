<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'student') {
    header('Location: login.html');
    exit();
}

$student_email = $_SESSION['email'];
$exam_id = intval($_GET['exam_id'] ?? 0);

if ($exam_id <= 0) {
    die("Invalid Exam ID.");
}

// Fetch exam info
$stmt = $conn->prepare("SELECT title, duration_minutes FROM Exam_T WHERE exam_id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$exam = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$exam) die("Exam not found.");

// Fetch questions
$stmt = $conn->prepare("SELECT question_id, question_text, option_a, option_b, option_c, option_d, correct_option 
                        FROM Question_T WHERE exam_id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$questions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Give Exam: <?= htmlspecialchars($exam['title']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  .question-box { 
      margin-bottom: 20px; 
      padding: 15px; 
      border: 1px solid #ccc; 
      border-radius: 5px; 
  }
</style>
</head>
<body>
<div class="container mt-4">
  <h2><?= htmlspecialchars($exam['title']) ?></h2>
  <p>Time Remaining: <span id="timer"></span></p>

  <form id="examForm" method="POST" action="submit_exam.php">
    <input type="hidden" name="exam_id" value="<?= $exam_id ?>">
    <?php foreach ($questions as $index => $q): ?>
      <div class="question-box">
        <p><strong>Q<?= $index+1 ?>: <?= htmlspecialchars($q['question_text']) ?></strong></p>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="answers[<?= $q['question_id'] ?>]" value="A" id="q<?= $q['question_id'] ?>a">
          <label class="form-check-label" for="q<?= $q['question_id'] ?>a"><?= htmlspecialchars($q['option_a']) ?></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="answers[<?= $q['question_id'] ?>]" value="B" id="q<?= $q['question_id'] ?>b">
          <label class="form-check-label" for="q<?= $q['question_id'] ?>b"><?= htmlspecialchars($q['option_b']) ?></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="answers[<?= $q['question_id'] ?>]" value="C" id="q<?= $q['question_id'] ?>c">
          <label class="form-check-label" for="q<?= $q['question_id'] ?>c"><?= htmlspecialchars($q['option_c']) ?></label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="answers[<?= $q['question_id'] ?>]" value="D" id="q<?= $q['question_id'] ?>d">
          <label class="form-check-label" for="q<?= $q['question_id'] ?>d"><?= htmlspecialchars($q['option_d']) ?></label>
        </div>
      </div>
    <?php endforeach; ?>

    <button type="submit" class="btn btn-success">Submit Exam</button>
  </form>
</div>

<script>
let duration = <?= intval($exam['duration_minutes']) ?> * 60; // total seconds
const timerEl = document.getElementById('timer');
const form = document.getElementById('examForm');

function updateTimer() {
  let minutes = Math.floor(duration / 60);
  let seconds = duration % 60;
  timerEl.textContent = minutes + ":" + (seconds < 10 ? '0' : '') + seconds;

  if (duration <= 0) {
    timerEl.textContent = "0:00";
    setTimeout(() => {
      alert("Time is up! Submitting your exam...");
      if (typeof form.requestSubmit === "function") {
        form.requestSubmit(); // modern browsers
      } else {
        form.submit(); // fallback
      }
    }, 500);
  } else {
    duration--;
  }
}

// Run updateTimer every 1 second
setInterval(updateTimer, 1000);
updateTimer();
</script>
</body>
</html>
