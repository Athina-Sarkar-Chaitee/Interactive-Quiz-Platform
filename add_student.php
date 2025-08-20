<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $name = trim($_POST['name']);
    $password = trim($_POST['password']);
    if (!$email || !$name || !$password) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT email FROM User_T WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Email already exists.";
        } else {
            
            $role = 'student';
            $created_at = date('Y-m-d'); 

            $stmt2 = $conn->prepare("INSERT INTO User_T (email, name, password, role, created_at) VALUES (?, ?, ?, ?, ?)");
            $stmt2->bind_param("sssss", $email, $name, $password, $role, $created_at);

            if ($stmt2->execute()) {
                
                header("Location: manage_student.html");
                exit();
            } else {
                $error = "Failed to add student. Error: " . $stmt2->error;
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Add New Student</h2>
  <?php if(!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

  <form method="post" action="add_student.php">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="text" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Add Student</button>
    <a href="manage_student.html" class="btn btn-secondary ms-2">Back</a>
  </form>
</div>
</body>
</html>
