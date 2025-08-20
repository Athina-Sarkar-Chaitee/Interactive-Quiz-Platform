<?php
session_start();
include 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.html');
    exit();
}

$admin_email = $_SESSION['email'];
$success = '';
$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("UPDATE User_T SET name = ?, password = ? WHERE email = ?");
        $stmt->bind_param("sss", $name, $password, $admin_email);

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
$stmt->bind_param("s", $admin_email);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard - Interactive Quiz Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css">
  <style>
    
    body {
      overflow-x: hidden; 
    }

    .content {
      max-width: 1200px;  
      margin: 0 auto;
      padding: 20px 15px 20px 200px; 
    }
        .navbar.bg-purple .navbar-nav .nav-link.active,
    .navbar.bg-purple .navbar-nav .nav-link[aria-current="page"] {
      color: black !important;
      background-color: #fff !important;
      border-radius: 6px;
      padding: 5px 10px;
    }

    .stat-box {
      cursor: pointer;
    }

    .table td, .table th, .card {
      word-break: break-word; 
    }

    .chart-container {
      height: 350px; 
    }

    .navbar {
      z-index: 1000;
    }

    .stat-box:hover {
      transform: scale(1.02);
      transition: 0.2s;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-purple">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Admin Panel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link " href="admin.html"><i class="bi bi-house-fill me-2"></i>Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="create.html"><i class="bi bi-pencil-square me-2"></i>Create Test</a></li>
          <li class="nav-item"><a class="nav-link " href="view_exam.html"><i class="bi bi-journal-text me-2"></i>View Exams</a></li>
          <li class="nav-item"><a class="nav-link" href="result.html"><i class="bi bi-bar-chart-line-fill me-2"></i>View Result</a></li>
          <li class="nav-item"><a class="nav-link" href="manage_student.html"><i class="bi bi-person-lines-fill me-2"></i>Manage Student</a></li>
          <li class="nav-item"><a class="nav-link" href="manage_teacher.html"><i class="bi bi-person-workspace me-2"></i>Manage Teacher</a></li>
          <li class="nav-item"><a class="nav-link active" href="admin_profile.php"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="login.html"><i class="bi bi-box-arrow-right me-2"></i>Log Out</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
      <h2 class="mb-4">Admin Profile</h2>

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
