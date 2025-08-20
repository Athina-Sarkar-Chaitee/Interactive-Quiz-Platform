<?php
// Enable full error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

// Handle GET request for fetching existing exam titles with durations
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['get_titles'])) {
    $result = $conn->query("SELECT title, duration_minutes FROM Exam_T ORDER BY title ASC");
    $titles = [];
    while ($row = $result->fetch_assoc()) {
        $titles[] = $row; // Each row has 'title' and 'duration_minutes'
    }
    header('Content-Type: application/json');
    echo json_encode($titles);
    exit();
}

// Handle POST request for creating or updating exam and adding questions
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate required POST data
    $required = ['title','duration','questions','option_a','option_b','option_c','option_d','correct_option'];
    foreach($required as $field) {
        if (!isset($_POST[$field])) {
            die("Error: Missing POST data: $field");
        }
    }

    $title = trim($_POST['title']);
    $duration = intval($_POST['duration']);
    $questions = $_POST['questions'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_option = $_POST['correct_option'];
    $created_at = date("Y-m-d H:i:s");

    // Validate arrays all same length
    $count = count($questions);
    if (!($count && $count === count($option_a) && $count === count($option_b) && $count === count($option_c) && $count === count($option_d) && $count === count($correct_option))) {
        die("Error: Question and option arrays do not match in length.");
    }

    // Check if exam title exists
    $stmt_check = $conn->prepare("SELECT exam_id FROM Exam_T WHERE title = ?");
    $stmt_check->bind_param("s", $title);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Existing exam
        $stmt_check->bind_result($exam_id);
        $stmt_check->fetch();
        $stmt_check->close();

        // Clear old questions
        $del = $conn->prepare("DELETE FROM Question_T WHERE exam_id = ?");
        $del->bind_param("i", $exam_id);
        $del->execute();
        $del->close();

        // Update duration only
        $stmt_update = $conn->prepare("UPDATE Exam_T SET duration_minutes = ? WHERE exam_id = ?");
        $stmt_update->bind_param("ii", $duration, $exam_id);
        $stmt_update->execute();
        $stmt_update->close();

    } else {
        // New exam
        $stmt_check->close();
        $stmt = $conn->prepare("INSERT INTO Exam_T (title, duration_minutes, created_at) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $title, $duration, $created_at);
        $stmt->execute();
        $exam_id = $stmt->insert_id;
        $stmt->close();
    }

    // Insert each question
    $stmt_q = $conn->prepare("INSERT INTO Question_T (exam_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $validOptions = ['A','B','C','D'];

    for ($i = 0; $i < $count; $i++) {
        $correct = strtoupper(trim($correct_option[$i]));
        if (!in_array($correct, $validOptions)) {
            $correct = 'A'; // fallback
        }
        $stmt_q->bind_param("issssss", $exam_id, $questions[$i], $option_a[$i], $option_b[$i], $option_c[$i], $option_d[$i], $correct);
        $stmt_q->execute();
    }

    $stmt_q->close();
    $conn->close();

    // Redirect with success
    header("Location: teacher_create_test.html?success=1");
    exit();
}

// Invalid request fallback
echo "Invalid request.";
?>
