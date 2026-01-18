<!DOCTYPE html>
<html lang="en">

<head>
  <title>Edit Jenis Barang</title>
  <?= $this->include('partials/css') ?>
</head>

<body>

  <div class="container mt-5">
    <div class="col-md-6 mx-auto">
      <div class="card">
        <div class="card-body">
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
          <div class="card-header">
            <h5 class="mb-0">Edit Jenis Barang</h5>
          </div>

          <div class="card-body">
            <form action="/jenisbarang/update/<?= $jenis_barang['id'] ?>" method="post">
              <?= csrf_field() ?>

              <div class="mb-3">
                <label class="form-label">Nama Jenis</label>
                <input type="text" name="nama_jenis" class="form-control"
                  value="<?= esc($jenis_barang['nama_jenis']) ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control"
                  required><?= esc($jenis_barang['keterangan']) ?></textarea>
              </div>

              <div class="d-flex justify-content-between">
                <a href="/jenisbarang" class="btn btn-light me-2">
                  Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                  Update
                </button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>

</html>