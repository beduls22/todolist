<?php
include 'db.php';
include 'auth.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $task_id = $_GET['id'];
    
    // Pastikan pengguna hanya bisa mengubah status tugasnya sendiri
    $stmt_select = $conn->prepare("SELECT status FROM tasks WHERE id=? AND user_id=?");
    $stmt_select->bind_param("is", $task_id, $user_id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $new_status = ($row['status'] == 'Selesai') ? 'Belum Selesai' : 'Selesai';
        
        $stmt_update = $conn->prepare("UPDATE tasks SET status=? WHERE id=? AND user_id=?");
        $stmt_update->bind_param("sis", $new_status, $task_id, $user_id);
        
        if ($stmt_update->execute()) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error: " . $stmt_update->error;
        }
    } else {
        // Tugas tidak ditemukan atau bukan milik pengguna
        header("Location: index.php");
        exit();
    }
}
?>
