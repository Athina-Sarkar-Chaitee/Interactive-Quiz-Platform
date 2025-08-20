<?php
session_start();
include 'db.php';

// Check if teacher is logged in
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'teacher') {
    header('Location: login.html');
    exit();
}

$teacher_email = $_SESSION['email'];
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("UPDATE User_T SET name = ?, password = ? WHERE email = ?");
        $stmt->bind_param("sss", $name, $password, $teacher_email);

        if ($stmt->execute()) {
            $success = "Profile updated successfully.";
            $_SESSION['name'] = $name;
        } else {
            $error = "Failed to update profile.";
        }
        $stmt->close();
    }
}

// Fetch current user data
$stmt = $conn->prepare("SELECT name, password FROM User_T WHERE email = ?");
$stmt->bind_param("s", $teacher_email);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="teacher.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Teacher Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="teacher_dashboard.html"><i class="bi bi-pencil-square me-2"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="teacher_create_test.html"><i class="bi bi-pencil-square me-2"></i>Create Test</a></li>
        <li class="nav-item"><a class="nav-link" href="teacher_view_exam.html"><i class="bi bi-journal-text me-2"></i>View Exams</a></li>
        <li class="nav-item"><a class="nav-link" href="teacher_view_results.html"><i class="bi bi-bar-chart-line-fill me-2"></i>View Results</a></li>
        <li class="nav-item"><a class="nav-link" href="teacher_view_student.html"><i class="bi bi-person-lines-fill me-2"></i>View Students</a></li>
        <li class="nav-item"><a class="nav-link active" href="teacher_profile.php"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="login.html"><i class="bi bi-person-circle me-2"></i>Log Out</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">Teacher Profile</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($result['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="text" class="form-control" id="password" name="password" value="<?= htmlspecialchars($result['password']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
