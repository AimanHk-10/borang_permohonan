<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "kelab_bola_ptss");

if (!$conn) {
    die("Sambungan database gagal: " . mysqli_connect_error());
}

// Data asal
$data = [
    'nama' => '',
    'matrik' => '',
    'jabatan' => '',
    'semester' => '',
    'telefon' => '',
    'posisi' => '',
    'sebab' => ''
];

// Pilihan sumber data
$sumber = $_GET['sumber'] ?? 'session';

// Paparkan data Session
if ($sumber === 'session') {

    $data = $_SESSION['form_data'] ?? $data;
}

// Paparkan data Cookies
elseif ($sumber === 'cookies') {

    foreach ($data as $key => $value) {
        $data[$key] = $_COOKIE[$key] ?? '';
    }
}

// Paparkan data MySQL
elseif ($sumber === 'mysql') {

    $sql = "SELECT * FROM permohonan_kelab LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Ralat MySQL: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    }
}

// Ambil mesej ralat
$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_errors']);

// Panggil fail paparan
require 'borang.view.php';
