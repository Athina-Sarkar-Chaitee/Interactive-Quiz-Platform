<?php
include 'db.php';

// Handle GET request for fetching existing exam titles with durations
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['get_titles'])) {
    $result = $conn->query("SELECT title, duration_minutes FROM Exam_T ORDER BY title ASC");
    $titles = [];
    while ($row = $result->fetch_assoc()) {
        $titles[] = $row; 
    }
    header('Content-Type: application/json');
    echo json_encode($titles);
    exit();
}

// Handle POST request for creating or updating exam and adding questions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $duration = $_POST['duration'];
    $created_at = date("Y-m-d H:i:s");

    // Check if exam title already exists
    $stmt_check = $conn->prepare("SELECT exam_id FROM Exam_T WHERE title = ?");
    $stmt_check->bind_param("s", $title);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Existing exam: get its ID
        $stmt_check->bind_result($exam_id);
        $stmt_check->fetch();
        $stmt_check->close();

        // Optional: Update the duration if it has changed
        $stmt_update = $conn->prepare("UPDATE Exam_T SET duration_minutes = ? WHERE exam_id = ?");
        $stmt_update->bind_param("ii", $duration, $exam_id);
        $stmt_update->execute();
        $stmt_update->close();

    } else {
        // New exam: insert into Exam_T
        $stmt_check->close();
        $total_questions = count($_POST['questions']);
        $stmt = $conn->prepare("INSERT INTO Exam_T (title, total_questions, duration_minutes, created_at) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siss", $title, $total_questions, $duration, $created_at);
        $stmt->execute();
        $exam_id = $stmt->insert_id;
        $stmt->close();
    }

    // Insert each question into Question_T
    $questions = $_POST['questions'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_option = $_POST['correct_option'];

    $stmt_q = $conn->prepare("INSERT INTO Question_T (exam_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    for ($i = 0; $i < count($questions); $i++) {
        $stmt_q->bind_param("issssss", $exam_id, $questions[$i], $option_a[$i], $option_b[$i], $option_c[$i], $option_d[$i], $correct_option[$i]);
        $stmt_q->execute();
    }
    $stmt_q->close();
    $conn->close();

    header("Location: create.html?success=1");
    exit();
}

// Invalid request fallback
echo "Invalid request.";
?>
