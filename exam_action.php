<?php
header('Content-Type: application/json');
include 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if($action === 'delete') {
    // DELETE EXAM
    $examId = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;
    if($examId > 0) {
        // Delete questions first
        $stmt = $conn->prepare("DELETE FROM Question_T WHERE exam_id = ?");
        $stmt->bind_param("i", $examId);
        $stmt->execute();
        $stmt->close();

        // Delete exam
        $stmt = $conn->prepare("DELETE FROM Exam_T WHERE exam_id = ?");
        $stmt->bind_param("i", $examId);
        if($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete exam']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid Exam ID']);
    }

} elseif($action === 'edit') {
    // EDIT / UPDATE EXAM
    $examId = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $duration = isset($_POST['duration_minutes']) ? intval($_POST['duration_minutes']) : 0;

    if($examId > 0 && $title !== '' && $duration > 0) {
        $stmt = $conn->prepare("UPDATE Exam_T SET title = ?, duration_minutes = ? WHERE exam_id = ?");
        $stmt->bind_param("sii", $title, $duration, $examId);
        if($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update exam']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
    }

} elseif($action === 'fetch') {
    // FETCH EXAM DETAILS
    $examId = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;
    if($examId > 0){
        $stmt = $conn->prepare("SELECT exam_id, title, duration_minutes FROM Exam_T WHERE exam_id = ?");
        $stmt->bind_param("i", $examId);
        $stmt->execute();
        $result = $stmt->get_result();
        $exam = $result->fetch_assoc();

        if($exam){
            echo json_encode(['success' => true, 'exam' => $exam]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Exam not found']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid Exam ID']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

$conn->close();
?>
