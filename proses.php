<?php
session_start();

// Sambungan database
$conn = mysqli_connect("localhost", "root", "", "kelab_bola_ptss");

if (!$conn) {
    die("Sambungan database gagal: " . mysqli_connect_error());
}

// Ambil data daripada borang
$data = [
    'nama' => trim($_POST['nama'] ?? ''),
    'matrik' => trim($_POST['matrik'] ?? ''),
    'jabatan' => trim($_POST['jabatan'] ?? ''),
    'semester' => trim($_POST['semester'] ?? ''),
    'telefon' => trim($_POST['telefon'] ?? ''),
    'posisi' => trim($_POST['posisi'] ?? ''),
    'sebab' => trim($_POST['sebab'] ?? '')
];

// Validasi
$errors = [];

if ($data['nama'] === '') {
    $errors['nama'] = "Nama penuh diperlukan.";
}

if ($data['matrik'] === '') {
    $errors['matrik'] = "Nombor matrik diperlukan.";
}

if ($data['jabatan'] === '') {
    $errors['jabatan'] = "Jabatan diperlukan.";
}

if ($data['semester'] === '') {
    $errors['semester'] = "Semester diperlukan.";
}

if ($data['telefon'] === '') {
    $errors['telefon'] = "Nombor telefon diperlukan.";
}

if ($data['posisi'] === '') {
    $errors['posisi'] = "Posisi diperlukan.";
}

if ($data['sebab'] === '') {
    $errors['sebab'] = "Sebab permohonan diperlukan.";
}

// Jika terdapat ralat
if (!empty($errors)) {

    $_SESSION['form_data'] = $data;
    $_SESSION['form_errors'] = $errors;

    header("Location: index.php?sumber=session");
    exit();
}

// Simpan dalam Session
$_SESSION['form_data'] = $data;

// Simpan dalam Cookies selama 2 minit
foreach ($data as $key => $value) {
    setcookie($key, $value, time() + 120, "/");
}

// Semak sama ada rekod sudah wujud
$check = mysqli_query(
    $conn,
    "SELECT id FROM permohonan_kelab LIMIT 1"
);

if (!$check) {
    die("Ralat semakan MySQL: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($check);

// Jika rekod sudah wujud, UPDATE
if ($row) {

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
        $data['nama'],
        $data['matrik'],
        $data['jabatan'],
        $data['semester'],
        $data['telefon'],
        $data['posisi'],
        $data['sebab'],
        $row['id']
    );

} else {

    // Jika belum ada rekod, INSERT
    $sql = "INSERT INTO permohonan_kelab
            (nama, matrik, jabatan, semester, telefon, posisi, sebab)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $data['nama'],
        $data['matrik'],
        $data['jabatan'],
        $data['semester'],
        $data['telefon'],
        $data['posisi'],
        $data['sebab']
    );
}

// Jalankan arahan MySQL
if (mysqli_stmt_execute($stmt)) {

    header("Location: index.php?sumber=session");
    exit();

} else {
    die("Ralat MySQL: " . mysqli_stmt_error($stmt));
}
?>
