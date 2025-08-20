<?php
// db.php sudah memulai sesi, jadi tidak perlu session_start() lagi di sini
include 'db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Fungsi logout sudah dipindahkan ke logout.php untuk kejelasan
// function logout() {
//     session_unset();
//     session_destroy();
//     header("Location: login.php");
//     exit();
// }
?>
