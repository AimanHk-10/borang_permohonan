<?php

// Session
session_set_cookie_params(0);
session_start();

// Sambungan database
$conn = mysqli_connect("localhost", "root", "", "kelab_bola_ptss");

if (!$conn) {
    die("Sambungan database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Pastikan borang dihantar
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data daripada borang
    $nama = trim($_POST['nama'] ?? '');
    $matrik = trim($_POST['matrik'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $posisi = trim($_POST['posisi'] ?? '');
    $sebab = trim($_POST['sebab'] ?? '');

    // Simpan data dalam array
    $data = [
        'nama' => $nama,
        'matrik' => $matrik,
        'jabatan' => $jabatan,
        'semester' => $semester,
        'telefon' => $telefon,
        'posisi' => $posisi,
        'sebab' => $sebab
    ];

    // Validasi PHP
    $errors = [];

    if ($nama == '') {
        $errors['nama'] = "Sila isi nama penuh.";
    }

    if ($matrik == '') {
        $errors['matrik'] = "Sila isi nombor matrik.";
    }

    if ($jabatan == '') {
        $errors['jabatan'] = "Sila pilih jabatan.";
    } elseif (!in_array($jabatan, ['JTMK', 'JKE', 'JKM', 'JP', 'JPH'], true)) {
        $errors['jabatan'] = "Jabatan tidak sah.";
    }

    if ($semester == '') {
        $errors['semester'] = "Sila pilih semester.";
    } elseif (!in_array($semester, ['1', '2', '3', '4', '5'], true)) {
        $errors['semester'] = "Semester tidak sah.";
    }

    if ($telefon == '') {
        $errors['telefon'] = "Sila isi nombor telefon.";
    } elseif (!ctype_digit($telefon)) {
        $errors['telefon'] = "Nombor telefon mestilah angka sahaja.";
    }

    if ($posisi == '') {
        $errors['posisi'] = "Sila pilih posisi.";
    } elseif (!in_array($posisi, ['Penjaga Gol', 'Pertahanan', 'Tengah', 'Penyerang'], true)) {
        $errors['posisi'] = "Posisi tidak sah.";
    }

    if ($sebab == '') {
        $errors['sebab'] = "Sila nyatakan sebab menyertai kelab.";
    }

    // Jika terdapat ralat
    if (!empty($errors)) {

        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $data;

        mysqli_close($conn);

        header("Location: index.php");
        exit();

    }

    // Simpan data dalam SESSION
    $_SESSION['permohonan'] = $data;

    // Simpan data dalam COOKIES selama 2 minit
    setcookie(
        "permohonan",
        json_encode($data, JSON_UNESCAPED_UNICODE),
        time() + 120,
        "/"
    );

    // Simpan data dalam MYSQL
    $sql = "INSERT INTO permohonan_kelab
            (nama, matrik, jabatan, semester, telefon, posisi, sebab)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "sssssss",
            $nama,
            $matrik,
            $jabatan,
            $semester,
            $telefon,
            $posisi,
            $sebab
        );

        $success = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

    } else {

        $success = false;

    }

    // Mesej selepas proses
    if ($success) {

        $_SESSION['message'] = "Permohonan berjaya disimpan!";

    } else {

        $_SESSION['message'] = "Permohonan gagal disimpan dalam MySQL.";

    }

    // Tutup database
    mysqli_close($conn);

    // Redirect kembali ke index.php
    header("Location: index.php");
    exit();

}

// Jika bukan POST
mysqli_close($conn);

header("Location: index.php");
exit();

?>
