<?php
session_start();

// Sambungan database
$conn = mysqli_connect("localhost", "root", "", "kelab_bola_ptss");

if (!$conn) {
    die("Sambungan database gagal: " . mysqli_connect_error());
}

// Pastikan borang dihantar
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data daripada borang
    $nama = trim($_POST['nama'] ?? '');
    $matrik = trim($_POST['matrik'] ?? '');
    $jabatan = $_POST['jabatan'] ?? '';
    $semester = $_POST['semester'] ?? '';
    $telefon = trim($_POST['telefon'] ?? '');
    $posisi = $_POST['posisi'] ?? '';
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
    }

    if ($semester == '') {
        $errors['semester'] = "Sila pilih semester.";
    }

    if ($telefon == '') {
        $errors['telefon'] = "Sila isi nombor telefon.";
    } elseif (!ctype_digit($telefon)) {
        $errors['telefon'] = "Nombor telefon mestilah angka sahaja.";
    }

    if ($posisi == '') {
        $errors['posisi'] = "Sila pilih posisi.";
    }

    if ($sebab == '') {
        $errors['sebab'] = "Sila nyatakan sebab menyertai kelab.";
    }

    // Jika terdapat ralat
    if (!empty($errors)) {

        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $data;

        header("Location: index.php");
        exit();
    }

    // Simpan data dalam SESSION
    $_SESSION['permohonan'] = $data;

    // Simpan data dalam COOKIES selama 2 minit
    setcookie(
        "permohonan",
        json_encode($data),
        time() + 120,
        "/"
    );

    // Semak rekod dalam MySQL
    $check = mysqli_query(
        $conn,
        "SELECT id FROM permohonan_kelab ORDER BY id ASC LIMIT 1"
    );

    if (!$check) {
        die("Ralat MySQL: " . mysqli_error($conn));
    }

    // Jika rekod sudah wujud, UPDATE
    if (mysqli_num_rows($check) > 0) {

        $row = mysqli_fetch_assoc($check);
        $id = $row['id'];

        $sql = "UPDATE permohonan_kelab SET
                nama = ?,
                matrik = ?,
                jabatan = ?,
                semester = ?,
                telefon = ?,
                posisi = ?,
                sebab = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssssi",
            $nama,
            $matrik,
            $jabatan,
            $semester,
            $telefon,
            $posisi,
            $sebab,
            $id
        );

        $success = mysqli_stmt_execute($stmt);

    } else {

        // Jika kali pertama, INSERT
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

        $success = mysqli_stmt_execute($stmt);
    }

    // Mesej selepas proses
    if ($success) {
        $_SESSION['message'] = "Permohonan berjaya disimpan!";
    } else {
        $_SESSION['message'] = "Permohonan gagal disimpan.";
    }

    // Tutup statement dan database
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Kembali ke index.php
    header("Location: index.php");
    exit();
}

// Jika bukan POST
header("Location: index.php");
exit();
?>
