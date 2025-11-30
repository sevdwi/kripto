<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Catatan - CRUD XOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="mb-4">
        <h1 class="h3">Tambah Catatan Baru</h1>
        <a href="<?= site_url('notes') ?>" class="btn btn-secondary btn-sm mt-2">
            &larr; Kembali ke daftar
        </a>
    </div>

    <?php $errors = session('errors'); ?>
    <?php if (! empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="post" action="<?= site_url('notes/store') ?>">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="<?= old('title') ?>"
                           placeholder="Masukkan judul catatan">
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Rahasia</label>
                    <textarea name="secret"
                              class="form-control"
                              rows="5"
                              placeholder="Teks ini akan dienkripsi sebelum disimpan">
                        <?= old('secret') ?>
                    </textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= site_url('notes') ?>" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
