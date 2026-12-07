<?php
// SESSION tamat apabila browser ditutup
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

$papar = $_GET['papar'] ?? '';

$conn = mysqli_connect("localhost", "root", "", "kelab_bola_ptss");
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Kelab Bola PTSS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #ddd;
            font-family: Arial;
        }

        .paper {
            background: white;
            max-width: 750px;
            margin: 30px auto;
            padding: 35px;
        }

        .tajuk {
            background: #eee;
            padding: 8px;
            font-weight: bold;
            margin-top: 20px;
        }

        .menu {
            max-width: 750px;
            margin: 25px auto 0;
            text-align: right;
        }

        @media print {
            body { background: white; }
            .paper { margin: 0; }
            .butang, .menu { display: none; }
        }
    </style>
</head>

<body>

<!-- MENU SESSION COOKIES MYSQL -->
<div class="menu">
    <a href="index.php" class="btn btn-outline-dark btn-sm">BORANG</a>
    <a href="index.php?papar=session" class="btn btn-outline-primary btn-sm">SESSION</a>
    <a href="index.php?papar=cookies" class="btn btn-outline-secondary btn-sm">COOKIES</a>
    <a href="index.php?papar=mysql" class="btn btn-outline-success btn-sm">MYSQL</a>
</div>

<div class="paper shadow">

    <h5 class="text-center">BORANG PERMOHONAN KEAHLIAN</h5>
    <h5 class="text-center">KELAB BOLA SEPAK PTSS</h5>

    <hr>

    <?php if ($message != '') { ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>


    <!-- PAPARAN SESSION -->
    <?php if ($papar == 'session') { ?>

        <h5 class="text-primary">MAKLUMAT SESSION</h5>

        <?php if (isset($_SESSION['permohonan'])) { ?>

            <div class="list-group">
                <?php foreach ($_SESSION['permohonan'] as $key => $value) { ?>
                    <div class="list-group-item">
                        <strong>
                            <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $key))); ?>:
                        </strong>
                        <?php echo htmlspecialchars($value); ?>
                    </div>
                <?php } ?>
            </div>

        <?php } else { ?>

            <div class="alert alert-warning">
                Tiada maklumat SESSION.
            </div>

        <?php } ?>


    <!-- PAPARAN COOKIES -->
    <?php } elseif ($papar == 'cookies') { ?>

        <h5 class="text-secondary">MAKLUMAT COOKIES</h5>

        <?php if (isset($_COOKIE['permohonan'])) { ?>

            <?php $cookie = json_decode($_COOKIE['permohonan'], true); ?>

            <?php if (is_array($cookie)) { ?>

                <div class="list-group">
                    <?php foreach ($cookie as $key => $value) { ?>
                        <div class="list-group-item">
                            <strong>
                                <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $key))); ?>:
                            </strong>
                            <?php echo htmlspecialchars($value); ?>
                        </div>
                    <?php } ?>
                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="alert alert-warning">
                Cookies telah tamat tempoh atau tiada data.
            </div>

        <?php } ?>


    <!-- PAPARAN MYSQL -->
    <?php } elseif ($papar == 'mysql') { ?>

        <h5 class="text-success">MAKLUMAT MYSQL</h5>

        <?php if ($conn) { ?>

            <?php
            $result = mysqli_query($conn, "SELECT * FROM permohonan_kelab ORDER BY id DESC");
            ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>Nama</th>
                            <th>Matrik</th>
                            <th>Jabatan</th>
                            <th>Semester</th>
                            <th>Telefon</th>
                            <th>Posisi</th>
                            <th>Sebab</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                                <tr>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['matrik']); ?></td>
                                    <td><?php echo htmlspecialchars($row['jabatan']); ?></td>
                                    <td><?php echo htmlspecialchars($row['semester']); ?></td>
                                    <td><?php echo htmlspecialchars($row['telefon']); ?></td>
                                    <td><?php echo htmlspecialchars($row['posisi']); ?></td>
                                    <td><?php echo htmlspecialchars($row['sebab']); ?></td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="7" class="text-center">
                                    Tiada rekod permohonan.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>
                </table>
            </div>

        <?php } else { ?>

            <div class="alert alert-danger">
                Sambungan MySQL gagal.
            </div>

        <?php } ?>


    <!-- PAPARAN BORANG -->
    <?php } else { ?>

        <form action="proses.php" method="POST">

            <div class="tajuk">A. MAKLUMAT PEMOHON</div>

            <label class="form-label mt-3">
                Nama Penuh<span style="color:red;">*</span>
            </label>
            <input type="text" name="nama" class="form-control" required>

            <label class="form-label mt-3">
                Nombor Matrik<span style="color:red;">*</span>
            </label>
            <input type="text" name="matrik" class="form-control" required>

            <label class="form-label mt-3">
                Jabatan<span style="color:red;">*</span>
            </label>

            <select name="jabatan" class="form-select" required>
                <option value="">Pilih Jabatan</option>
                <option>JTMK</option>
                <option>JKE</option>
                <option>JKM</option>
                <option>JP</option>
                <option>JPH</option>
            </select>

            <label class="form-label mt-3">
                Semester<span style="color:red;">*</span>
            </label>

            <select name="semester" class="form-select" required>
                <option value="">Pilih Semester</option>
                <option value="1">Semester 1</option>
                <option value="2">Semester 2</option>
                <option value="3">Semester 3</option>
                <option value="4">Semester 4</option>
                <option value="5">Semester 5</option>
            </select>

            <label class="form-label mt-3">
                Nombor Telefon<span style="color:red;">*</span>
            </label>
            <input type="tel" name="telefon" class="form-control" required>

            <div class="tajuk">B. MAKLUMAT SUKAN</div>

            <label class="form-label mt-3">
                Posisi Pilihan<span style="color:red;">*</span>
            </label>

            <select name="posisi" class="form-select" required>
                <option value="">Pilih Posisi</option>
                <option>Penjaga Gol</option>
                <option>Pertahanan</option>
                <option>Tengah</option>
                <option>Penyerang</option>
            </select>

            <label class="form-label mt-3">
                Sebab Menyertai Kelab<span style="color:red;">*</span>
            </label>

            <textarea name="sebab" class="form-control" rows="3" required></textarea>

            <p style="color:red; font-size:13px;" class="mt-3">
                Peringatan: Pastikan semua maklumat yang dimasukkan adalah betul.
            </p>

            <div class="butang mt-4">

                <button type="submit" name="hantar" class="btn btn-success">
                    Hantar Permohonan
                </button>

                <button type="reset" class="btn btn-secondary">
                    Reset
                </button>

            </div>

        </form>

    <?php } ?>

    <div class="butang mt-4">

        <?php if ($papar != '') { ?>

            <a href="index.php" class="btn btn-secondary btn-sm">
                Kembali ke Borang
            </a>

        <?php } ?>

    </div>

</div>

</body>
</html>
