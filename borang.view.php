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

    <div class="card shadow">
        <div class="card-body p-4">

            <?php if ($papar == 'mysql') { ?>

                <!-- Paparan senarai MySQL -->
                <h4 class="text-center mb-4">
                    SENARAI PERMOHONAN MYSQL
                </h4>

                <?php if ($mysqlError != '') { ?>

                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($mysqlError); ?>
                    </div>

                <?php } elseif (!empty($senaraiPermohonan)) { ?>

                    <div class="list-group">

                        <?php foreach ($senaraiPermohonan as $row) { ?>

                            <div class="list-group-item mb-2">

                                <h6>
                                    <?php echo htmlspecialchars($row['nama']); ?>
                                </h6>

                                <p class="mb-1">
                                    Matrik: <?php echo htmlspecialchars($row['matrik']); ?>
                                </p>

                                <p class="mb-1">
                                    Jabatan: <?php echo htmlspecialchars($row['jabatan']); ?>
                                </p>

                                <p class="mb-1">
                                    Semester: <?php echo htmlspecialchars($row['semester']); ?>
                                </p>

                                <p class="mb-1">
                                    Telefon: <?php echo htmlspecialchars($row['telefon']); ?>
                                </p>

                                <p class="mb-1">
                                    Posisi: <?php echo htmlspecialchars($row['posisi']); ?>
                                </p>

                                <p class="mb-0">
                                    Sebab: <?php echo htmlspecialchars($row['sebab']); ?>
                                </p>

                            </div>

                        <?php } ?>

                    </div>

                <?php } else { ?>

                    <div class="alert alert-warning">
                        Tiada rekod permohonan dalam MySQL.
                    </div>

                <?php } ?>

            <?php } else { ?>

                <!-- Tajuk borang -->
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

                <!-- Borang permohonan -->
                <form action="proses.php" method="POST">

                    <h6 class="bg-light p-2">
                        A. MAKLUMAT PEMOHON
                    </h6>

                    <!-- Nama -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Penuh <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="nama"
                            class="form-control"
                            value="<?php echo htmlspecialchars($data['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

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

                        <input type="text" name="matrik"
                            class="form-control"
                            value="<?php echo htmlspecialchars($data['matrik'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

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

                                <option value="<?php echo htmlspecialchars($j); ?>"
                                    <?php if (($data['jabatan'] ?? '') == $j) echo 'selected'; ?>>

                                    <?php echo htmlspecialchars($j); ?>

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

                        <input type="text" name="telefon"
                            class="form-control"
                            value="<?php echo htmlspecialchars($data['telefon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                        <?php if (isset($errors['telefon'])) { ?>
                            <div class="text-danger small">
                                <?php echo htmlspecialchars($errors['telefon']); ?>
                            </div>
                        <?php } ?>

                    </div>

                    <h6 class="bg-light p-2">
                        B. MAKLUMAT SUKAN
                    </h6>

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

                                <option value="<?php echo htmlspecialchars($p); ?>"
                                    <?php if (($data['posisi'] ?? '') == $p) echo 'selected'; ?>>

                                    <?php echo htmlspecialchars($p); ?>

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

                        <textarea name="sebab"
                            class="form-control"
                            rows="3"><?php echo htmlspecialchars($data['sebab'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

                        <?php if (isset($errors['sebab'])) { ?>
                            <div class="text-danger small">
                                <?php echo htmlspecialchars($errors['sebab']); ?>
                            </div>
                        <?php } ?>

                    </div>

                    <!-- Button Submit -->
                    <div class="d-grid mt-4">

                        <button type="submit" name="hantar"
                            class="btn btn-primary">

                            Submit

                        </button>

                    </div>

                </form>

            <?php } ?>

        </div>
    </div>

</div>

</body>
</html>
