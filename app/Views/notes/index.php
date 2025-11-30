<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD XOR - Sevan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Simulasi CRUD + Stream XOR (CodeIgniter 4)</h1> <br>
        <a href="<?= site_url('notes/create') ?>" class="btn btn-primary">
            + Tambah Catatan
        </a>
    </div>
        <h3>
        Nama : Sevan Dwi Kusuma
        </h3>
        <h3>
        NIM : 240401020066
        </h3>
    </div>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('message')) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <strong>Daftar Catatan</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-light">
                    <tr>
                        <th style="width:5%;">ID</th>
                        <th style="width:15%;">Judul</th>
                        <th style="width:30%;">Isi Rahasia (plaintext)</th>
                        <th style="width:30%;">Ciphertext (di DB)</th>
                        <th style="width:12%;">Dibuat</th>
                        <th style="width:8%;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($notes)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                Belum ada data.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($notes as $note): ?>
                            <tr>
                                <td><?= esc($note['id']) ?></td>
                                <td><?= esc($note['title']) ?></td>
                                <td><?= nl2br(esc($note['secret_plain'])) ?></td>
                                <td style="font-size: 0.75rem; word-break: break-all;">
                                    <?= esc($note['secret_enc']) ?>
                                </td>
                                <td><?= esc($note['created_at']) ?></td>
                                <td>
                                    <a href="<?= site_url('notes/edit/' . $note['id']) ?>"
                                       class="btn btn-sm btn-warning mb-1">
                                        Edit
                                    </a>
                                    <a href="<?= site_url('notes/delete/' . $note['id']) ?>"
                                       class="btn btn-sm btn-danger mb-1"
                                       onclick="return confirm('Yakin ingin menghapus data ini?');">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
