<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Kelab Bola PTSS</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <!-- Button Session, Cookies & MySQL -->
            <div class="d-flex justify-content-end gap-2 mb-3">

                <a href="index.php?sumber=session"
                   class="btn btn-sm <?= ($sumber === 'session') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Session
                </a>

                <a href="index.php?sumber=cookies"
                   class="btn btn-sm <?= ($sumber === 'cookies') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Cookies
                </a>

                <a href="index.php?sumber=mysql"
                   class="btn btn-sm <?= ($sumber === 'mysql') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    MySQL
                </a>

            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <!-- Tajuk Borang -->
                    <h3 class="card-title mb-4">
                        Borang Permohonan Kelab Bola PTSS
                    </h3>

                    <!-- Borang Permohonan -->
                    <form action="proses.php" method="POST" novalidate>

                        <!-- Nama Penuh -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama Penuh <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                                id="nama"
                                name="nama"
                                value="<?= htmlspecialchars($data['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                            <?php if (isset($errors['nama'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['nama']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- No. Matrik -->
                        <div class="mb-3">
                            <label for="matrik" class="form-label">
                                No. Matrik <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['matrik']) ? 'is-invalid' : '' ?>"
                                id="matrik"
                                name="matrik"
                                value="<?= htmlspecialchars($data['matrik'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                            <?php if (isset($errors['matrik'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['matrik']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Jabatan -->
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">
                                Jabatan <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['jabatan']) ? 'is-invalid' : '' ?>"
                                id="jabatan"
                                name="jabatan"
                                value="<?= htmlspecialchars($data['jabatan'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                            <?php if (isset($errors['jabatan'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['jabatan']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Semester -->
                        <div class="mb-3">
                            <label for="semester" class="form-label">
                                Semester <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['semester']) ? 'is-invalid' : '' ?>"
                                id="semester"
                                name="semester"
                                value="<?= htmlspecialchars($data['semester'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                            <?php if (isset($errors['semester'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['semester']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Nombor Telefon -->
                        <div class="mb-3">
                            <label for="telefon" class="form-label">
                                Nombor Telefon <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['telefon']) ? 'is-invalid' : '' ?>"
                                id="telefon"
                                name="telefon"
                                value="<?= htmlspecialchars($data['telefon'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                            <?php if (isset($errors['telefon'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['telefon']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Posisi -->
                        <div class="mb-3">
                            <label for="posisi" class="form-label">
                                Posisi <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['posisi']) ? 'is-invalid' : '' ?>"
                                id="posisi"
                                name="posisi"
                                value="<?= htmlspecialchars($data['posisi'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                            <?php if (isset($errors['posisi'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['posisi']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Sebab Permohonan -->
                        <div class="mb-4">
                            <label for="sebab" class="form-label">
                                Sebab Permohonan <span class="text-danger">*</span>
                            </label>

                            <textarea
                                class="form-control <?= isset($errors['sebab']) ? 'is-invalid' : '' ?>"
                                id="sebab"
                                name="sebab"
                                rows="3"><?= htmlspecialchars($data['sebab'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                            <?php if (isset($errors['sebab'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['sebab']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Button Submit -->
                        <button type="submit" class="btn btn-primary w-100">
                            Submit
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
