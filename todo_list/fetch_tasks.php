<?php
include 'db.php';
// auth.php sudah di-include di index.php dan redirectIfNotLoggedIn() sudah dipanggil
// Jadi, kita bisa langsung mengakses $_SESSION['user_id'] di sini.

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM tasks WHERE user_id = $user_id ORDER BY 
        FIELD(priority, 'Tinggi', 'Sedang', 'Rendah'),
        deadline ASC";
$result = $conn->query($sql);
?>
