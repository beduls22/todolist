<?php
include 'db.php';
include 'auth.php'; // Sertakan auth.php
redirectIfNotLoggedIn(); // Redirect jika belum login

include 'fetch_tasks.php'; // fetch_tasks.php akan disesuaikan untuk mengambil tugas berdasarkan user_id
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APLIKASI TODO_LIST</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header-container">
            <h1>TODO LIST</h1>
            <div class="auth-info">
                <?php if (isLoggedIn()): ?>
                    <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <a href="logout.php" class="action-btn logout-btn">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="action-btn login-btn">Login</a>
                    <a href="register.php" class="action-btn register-btn">Register</a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Add Task Form -->
        <div class="task-form">
            <div class="form-header">Tambah Tugas Baru</div>
            <form method="POST" action="add.php">
                <div class="form-group">
                    <label for="task_name">Nama Tugas</label>
                    <input type="text" id="task_name" name="task_name" required>
                </div>
                <div class="form-group">
                    <label for="priority">Prioritas</label>
                    <select id="priority" name="priority" required>
                        <option value="Tinggi">Tinggi</option>
                        <option value="Sedang" selected>Sedang</option>
                        <option value="Rendah">Rendah</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline">
                </div>
                <button type="submit">Tambahkan Tugas</button>
            </form>
        </div>
        
        <!-- Tasks Table -->
        <table>
            <thead>
                <tr>
                    <th>Nama Tugas</th>
                    <th>Status</th>
                    <th>Prioritas</th>
                    <th>Tanggal Dibuat</th>
                    <th>Deadline</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    $today = date('Y-m-d');
                    while($row = $result->fetch_assoc()) {
                        $is_overdue = ($row['deadline'] && $row['status'] != 'Selesai' && $row['deadline'] < $today);
                        $status_class = ($row['status'] == 'Selesai') ? 'status-selesai' : 'status-belum-selesai';
                        $priority_class = '';
                        switch($row['priority']) {
                            case 'Tinggi': $priority_class = 'priority-high'; break;
                            case 'Sedang': $priority_class = 'priority-medium'; break;
                            case 'Rendah': $priority_class = 'priority-low'; break;
                        }
                        
                        echo "<tr class='" . ($row['status'] == 'Selesai' ? 'completed' : '') . ($is_overdue ? ' overdue' : '') . "'>";
                        echo "<td>" . htmlspecialchars($row['task_name']) . "</td>";
                        echo "<td><span class='status-pill $status_class'>" . $row['status'] . "</span></td>";
                        echo "<td class='$priority_class'>" . $row['priority'] . "</td>";
                        echo "<td>" . $row['created_at'] . "</td>";
                        echo "<td>" . ($row['deadline'] ? $row['deadline'] : '-') . "</td>";
                        echo "<td>";
                        echo "<a href='toggle_status.php.php?id=" . $row['id'] . "' class='action-btn complete-btn'>" . ($row['status'] == 'Selesai' ? 'Batalkan' : 'Selesai') . "</a>";
                        echo "<a href='edit.php?id=" . $row['id'] . "' class='action-btn edit-btn'>Edit</a>";
                        echo "<a href='delete.php?id=" . $row['id'] . "' class='action-btn delete-btn' onclick=\"return confirm('Apakah Anda yakin ingin menghapus tugas ini?')\">Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>Tidak ada tugas yang ditemukan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
