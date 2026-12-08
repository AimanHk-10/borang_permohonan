<?php
session_set_cookie_params(0);
session_start();

// Sambungan database
$conn = mysqli_connect("localhost", "root", "", "kelab_bola_ptss");

// Ambil mesej dan ralat
$message = $_SESSION['message'] ?? '';
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['message']);
unset($_SESSION['errors']);
unset($_SESSION['old']);

// Tentukan jenis paparan
$papar = $_GET['papar'] ?? '';
$data = [];

// Paparan SESSION
if ($papar == 'session') {
    $data = $_SESSION['permohonan'] ?? [];
}

// Paparan COOKIES
elseif ($papar == 'cookies') {
    if (isset($_COOKIE['permohonan'])) {
        $data = json_decode($_COOKIE['permohonan'], true) ?? [];
    }
}

// Paparan MYSQL
elseif ($papar == 'mysql') {
    if ($conn) {
        $sql = mysqli_query(
            $conn,
            "SELECT * FROM permohonan_kelab ORDER BY id ASC LIMIT 1"
        );

        if ($sql && mysqli_num_rows($sql) > 0) {
            $data = mysqli_fetch_assoc($sql);
        }
    }
}

// Jika ada kesalahan, paparkan semula data lama
if (!empty($old)) {
    $data = $old;
}

// Panggil fail paparan
require __DIR__ . '/borang.view.php';
