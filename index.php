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

// Jika ada kesalahan, paparkan semula data yang diisi
if (!empty($old)) {
    $data = $old;
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Kelab Bola PTSS</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- Tiga button di kanan atas -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?papar=session" class="btn btn-primary">
            Session
        </a>

        <a href="index.php?papar=cookies" class="btn btn-secondary">
            Cookies
        </a>

        <a href="index.php?papar=mysql" class="btn btn-success">
            MySQL
        </a>

    </div>

    <!-- Tajuk borang -->
    <div class="card shadow">
        <div class="card-body p-4">

            <h4 class="text-center">
                BORANG PERMOHONAN KEAHLIAN
            </h4>

            <h5 class="text-center">
                KELAB BOLA SEPAK PTSS
            </h5>

            <hr>

            <!-- Mesej -->
            <?php if ($message != '') { ?>
                <div class="alert alert-info">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <?php if (!$conn) { ?>
                <div class="alert alert-danger">
                    Sambungan MySQL gagal.
                </div>
            <?php } ?>

            <!-- Borang permohonan -->
            <form action="proses.php" method="POST">

                <h6 class="bg-light p-2">A. MAKLUMAT PEMOHON</h6>

                <!-- Nama -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama" class="form-control"
                        value="<?php echo htmlspecialchars($data['nama'] ?? '', ENT_QUOTES); ?>">

                    <?php if (isset($errors['nama'])) { ?>
                        <div class="text-danger small">
                            <?php echo htmlspecialchars($errors['nama']); ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- Matrik -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Matrik <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="matrik" class="form-control"
                        value="<?php echo htmlspecialchars($data['matrik'] ?? '', ENT_QUOTES); ?>">

                    <?php if (isset($errors['matrik'])) { ?>
                        <div class="text-danger small">
                            <?php echo htmlspecialchars($errors['matrik']); ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- Jabatan -->
                <div class="mb-3">

                    <label class="form-label">
                        Jabatan <span class="text-danger">*</span>
                    </label>

                    <select name="jabatan" class="form-select">

                        <option value="">Pilih Jabatan</option>

                        <?php
                        $jabatan = ['JTMK', 'JKE', 'JKM', 'JP', 'JPH'];

                        foreach ($jabatan as $j) {
                        ?>

                            <option value="<?php echo $j; ?>"
                                <?php if (($data['jabatan'] ?? '') == $j) echo 'selected'; ?>>
                                <?php echo $j; ?>
                            </option>

                        <?php } ?>

                    </select>

                    <?php if (isset($errors['jabatan'])) { ?>
                        <div class="text-danger small">
                            <?php echo htmlspecialchars($errors['jabatan']); ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- Semester -->
                <div class="mb-3">

                    <label class="form-label">
                        Semester <span class="text-danger">*</span>
                    </label>

                    <select name="semester" class="form-select">

                        <option value="">Pilih Semester</option>

                        <?php for ($i = 1; $i <= 5; $i++) { ?>

                            <option value="<?php echo $i; ?>"
                                <?php if (($data['semester'] ?? '') == $i) echo 'selected'; ?>>
                                Semester <?php echo $i; ?>
                            </option>

                        <?php } ?>

                    </select>

                    <?php if (isset($errors['semester'])) { ?>
                        <div class="text-danger small">
                            <?php echo htmlspecialchars($errors['semester']); ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- Telefon -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Telefon <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="telefon" class="form-control"
                        value="<?php echo htmlspecialchars($data['telefon'] ?? '', ENT_QUOTES); ?>">

                    <?php if (isset($errors['telefon'])) { ?>
                        <div class="text-danger small">
                            <?php echo htmlspecialchars($errors['telefon']); ?>
                        </div>
                    <?php } ?>

                </div>

                <h6 class="bg-light p-2">B. MAKLUMAT SUKAN</h6>

                <!-- Posisi -->
                <div class="mb-3">

                    <label class="form-label">
                        Posisi Pilihan <span class="text-danger">*</span>
                    </label>

                    <select name="posisi" class="form-select">

                        <option value="">Pilih Posisi</option>

                        <?php
                        $posisi = ['Penjaga Gol', 'Pertahanan', 'Tengah', 'Penyerang'];

                        foreach ($posisi as $p) {
                        ?>

                            <option value="<?php echo $p; ?>"
                                <?php if (($data['posisi'] ?? '') == $p) echo 'selected'; ?>>
                                <?php echo $p; ?>
                            </option>

                        <?php } ?>

                    </select>

                    <?php if (isset($errors['posisi'])) { ?>
                        <div class="text-danger small">
                            <?php echo htmlspecialchars($errors['posisi']); ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- Sebab -->
                <div class="mb-3">

                    <label class="form-label">
                        Sebab Menyertai Kelab <span class="text-danger">*</span>
                    </label>

                    <textarea name="sebab" class="form-control" rows="3"><?php
                        echo htmlspecialchars($data['sebab'] ?? '', ENT_QUOTES);
                    ?></textarea>

                    <?php if (isset($errors['sebab'])) { ?>
                        <div class="text-danger small">
                            <?php echo htmlspecialchars($errors['sebab']); ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- Button Submit -->
                <div class="d-grid mt-4">

                    <button type="submit" name="hantar" class="btn btn-primary">
                        Submit
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
