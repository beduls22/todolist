<?php
include 'db.php';
include 'auth.php';
redirectIfNotLoggedIn(); // Pastikan pengguna sudah login

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_name = $_POST['task_name'];
    $priority = $_POST['priority'];
    $deadline = $_POST['deadline'];
    $created_at = date('Y-m-d');
    $user_id = $_SESSION['user_id']; // Ambil user_id dari sesi
    
    $stmt = $conn->prepare("INSERT INTO tasks (task_name, priority, created_at, deadline, user_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $task_name, $priority, $created_at, $deadline, $user_id); // Tambahkan 'i' untuk integer user_id
    
    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
