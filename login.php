<?php
session_start(); 
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $sql = "SELECT * FROM User_T WHERE name = ? AND role = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $name, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if ($pass === $user['password']) { 
            // Save login info in session
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $role;
            $_SESSION['name'] = $user['name'];

            // Redirect based on role
            if ($role === 'admin') {
                header("Location: admin.html");
                exit();
            } elseif ($role === 'teacher') {
                header("Location: teacher_dashboard.html");
                exit();
            } elseif ($role === 'student') {
                header("Location: student_dash.php");
                exit();
            } else {
                echo "❌ Unknown role.";
            }
        } else {
            echo "❌ Incorrect password.";
        }
    } else {
        echo "❌ User not found or role mismatch.";
    }

    $stmt->close();
    $conn->close();
}
?>
