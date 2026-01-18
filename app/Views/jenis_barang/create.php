<!DOCTYPE html>
<html lang="en">

<head>
  <title>Tambah Jenis Barang</title>
  <?= $this->include('partials/css') ?>
</head>

<body>

  <div class="container mt-5">
    <div class="col-md-6 mx-auto">
      <div class="card">
        <div class="card-body">

          <h5 class="mb-4">Tambah Jenis Barang</h5>

          <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                  <li><?= esc($error) ?></li>
                <?php endforeach ?>
              </ul>
            </div>
          <?php endif ?>

          <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
              <?= session()->getFlashdata('success') ?>
            </div>
          <?php endif ?>

          <form action="<?= base_url('jenisbarang/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
              <label>Nama Jenis</label>
              <input type="text" name="nama_jenis" class="form-control" value="<?= old('nama_jenis') ?>" required>
            </div>

            <div class="mb-3">
              <label>Keterangan</label>
              <textarea name="keterangan" class="form-control" required><?= old('keterangan') ?></textarea>
            </div>


            <div class="d-flex justify-content-end">
              <a href="/jenisbarang" class="btn btn-light me-2">Kembali</a>
              <button class="btn btn-primary">Simpan</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>

</body>

</html>