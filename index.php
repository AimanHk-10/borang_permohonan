<?php

// Session
session_set_cookie_params(0);
session_start();

// Sambungan database
$conn = mysqli_connect("localhost", "root", "", "kelab_bola_ptss");

// Semak sambungan database
if (!$conn) {
    die("Sambungan database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Ambil mesej dan ralat
$message = $_SESSION['message'] ?? '';
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

// Padam mesej selepas dibaca
unset($_SESSION['message']);
unset($_SESSION['errors']);
unset($_SESSION['old']);

// Jenis paparan
$papar = $_GET['papar'] ?? '';

$data = [];
$senaraiPermohonan = [];
$mysqlError = '';

// Paparan selepas Submit
if ($papar == '') {

    $data = $_SESSION['permohonan'] ?? [];

}

// Paparan Session
elseif ($papar == 'session') {

    $data = $_SESSION['permohonan'] ?? [];

}

// Paparan Cookies
elseif ($papar == 'cookies') {

    if (isset($_COOKIE['permohonan'])) {

        $cookieData = json_decode($_COOKIE['permohonan'], true);

        if (is_array($cookieData)) {
            $data = $cookieData;
        }

    }

}

// Paparan MySQL
elseif ($papar == 'mysql') {

    $sql = mysqli_query(
        $conn,
        "SELECT * FROM permohonan_kelab ORDER BY id DESC"
    );

    if ($sql) {

        while ($row = mysqli_fetch_assoc($sql)) {
            $senaraiPermohonan[] = $row;
        }

    } else {

        $mysqlError = "Ralat MySQL: " . mysqli_error($conn);

    }

}

// Jika terdapat ralat validasi, paparkan data lama
if (!empty($old)) {
    $data = $old;
}

// Panggil fail paparan
require __DIR__ . '/borang.view.php';

// Tutup database
mysqli_close($conn);

?>
