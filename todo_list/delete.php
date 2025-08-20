<?php
include 'db.php';
include 'auth.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $task_id = $_GET['id'];
    
    // Pastikan pengguna hanya bisa menghapus tugasnya sendiri
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id=? AND user_id=?");
    $stmt->bind_param("is", $task_id, $user_id);
    
    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
