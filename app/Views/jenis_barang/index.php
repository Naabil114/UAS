<!DOCTYPE html>
<html lang="en">

<head>
    <title>Data Barang</title>
    <?= $this->include('partials/css') ?>
</head>

<body>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="page-title">Data Jenis Barang</h4>
            <a href="/jenisbarang/create" class="btn btn-primary">
                <i class="bi bi-plus"></i> Tambah Jenis Barang
            </a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata(key: 'error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-x-circle"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>


        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>#</th>
                            <th>Nama Jenis</th>
                            <th>Keterangan</th>
                            <th width="130">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($data as $u): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= esc($u['nama_jenis']) ?></td>

                                <td><?= esc($u['keterangan']) ?></td>
                                
                                <td class="text-center">
                                    <a href="/jenisbarang/edit/<?= $u['id'] ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="/jenisbarang/delete/<?= $u['id'] ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus data?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</body>

</html>