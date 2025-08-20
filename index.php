<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $name = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    // Add today's date for created_at
    $created_at = date("Y-m-d");

    $sql = "INSERT INTO User_T (email, name, password, role, created_at) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssss", $email, $name, $pass, $role, $created_at);

        if ($stmt->execute()) {
            // Redirect to login.html after success
            echo "<script>
                alert('✅ Account created successfully!');
                window.location.href = 'login.html';
            </script>";
            exit;
        } else {
            echo "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "❌ Failed to prepare statement: " . $conn->error;
    }

    $conn->close();
} else {
    echo "❌ Invalid request.";
}
?>
