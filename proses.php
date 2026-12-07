<?php
session_start();

// Sambungan MySQL
$conn = mysqli_connect("localhost", "root", "", "kelab_bola_ptss");

if (!$conn) {
    die("Sambungan database gagal.");
}

// Ambil data daripada borang
if (isset($_POST['hantar'])) {

    $nama = trim($_POST['nama']);
    $matrik = trim($_POST['matrik']);
    $jabatan = trim($_POST['jabatan']);
    $semester = trim($_POST['semester']);
    $telefon = trim($_POST['telefon']);
    $posisi = trim($_POST['posisi']);
    $sebab = trim($_POST['sebab']);

    // Simpan SESSION
    $_SESSION['permohonan'] = [
        'nama' => $nama,
        'matrik' => $matrik,
        'jabatan' => $jabatan,
        'semester' => $semester,
        'telefon' => $telefon,
        'posisi' => $posisi,
        'sebab' => $sebab
    ];

    // Simpan COOKIES selama 60 saat
    $data = $_SESSION['permohonan'];

    // Simpan data dalam COOKIES selama 7 hari
    setcookie("permohonan", json_encode($data), time() + (60 * 60 * 24), "/");

    // Simpan data ke MySQL
    $sql = "INSERT INTO permohonan_kelab
    (nama, matrik, jabatan, semester, telefon, posisi, sebab)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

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

    if (mysqli_stmt_execute($stmt)) {

        $_SESSION['message'] = "Permohonan berjaya dihantar!";

        header("Location: index.php");
        exit();

    } else {

        die("Ralat menyimpan data: " . mysqli_error($conn));
    }

} else {

    header("Location: index.php");
    exit();
}
?>
