<?php
include 'db.php';
include 'auth.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'];
    $task_name = $_POST['task_name'];
    $priority = $_POST['priority'];
    $deadline = $_POST['deadline'];
    
    // Pastikan pengguna hanya bisa mengedit tugasnya sendiri
    $stmt = $conn->prepare("UPDATE tasks SET task_name=?, priority=?, deadline=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sssis", $task_name, $priority, $deadline, $task_id, $user_id);
    
    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    $task_id = $_GET['id'];
    // Pastikan pengguna hanya bisa melihat tugasnya sendiri
    $stmt = $conn->prepare("SELECT * FROM tasks WHERE id=? AND user_id=?");
    $stmt->bind_param("is", $task_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $task = $result->fetch_assoc();

    if (!$task) {
        // Jika tugas tidak ditemukan atau bukan milik pengguna, redirect
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Tugas</h1>
        <form method="POST" action="">
            <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
            <div class="form-group">
                <label for="task_name">Nama Tugas</label>
                <input type="text" id="task_name" name="task_name" value="<?php echo htmlspecialchars($task['task_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="priority">Prioritas</label>
                <select id="priority" name="priority" required>
                    <option value="Tinggi" <?php echo ($task['priority'] == 'Tinggi') ? 'selected' : ''; ?>>Tinggi</option>
                    <option value="Sedang" <?php echo ($task['priority'] == 'Sedang') ? 'selected' : ''; ?>>Sedang</option>
                    <option value="Rendah" <?php echo ($task['priority'] == 'Rendah') ? 'selected' : ''; ?>>Rendah</option>
                </select>
            </div>
            <div class="form-group">
                <label for="deadline">Deadline</label>
                <input type="date" id="deadline" name="deadline" value="<?php echo $task['deadline']; ?>">
            </div>
            <button type="submit">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>
