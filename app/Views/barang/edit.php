<!DOCTYPE html>
<html lang="en">

<head>
  <title>Edit Barang</title>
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
            <h5 class="mb-0">Edit Barang</h5>
          </div>

          <div class="card-body">
            <form action="/barang/update/<?= $barang['id'] ?>" method="post" enctype="multipart/form-data">
              <?= csrf_field() ?>

              <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama" class="form-control" value="<?= esc($barang['nama']) ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="text" id="harga_view" class="form-control"
                  value="<?= number_format($barang['harga'], 0, ',', '.') ?>" oninput="formatAngka(this, 'harga')"
                  required>

                <input type="hidden" name="harga" id="harga" value="<?= esc($barang['harga']) ?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="text" id="stok_view" class="form-control"
                  value="<?= number_format($barang['stok'], 0, ',', '.') ?>" oninput="formatAngka(this, 'stok')"
                  required>

                <input type="hidden" name="stok" id="stok" value="<?= esc($barang['stok']) ?>">
              </div>


              <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label><br>
                <?php if (!empty($barang['gambar'])): ?>
                  <img src="<?= base_url('uploads/barang/' . $barang['gambar']) ?>" width="120"
                    class="rounded shadow-sm mb-2">
                <?php else: ?>
                  <p class="text-muted">No Image</p>
                <?php endif ?>
              </div>

              <div class="mb-3">
                <label class="form-label">Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <small class="text-muted">
                  Biarkan kosong jika tidak ingin mengganti gambar
                </small>
              </div>

              <div class="d-flex justify-content-between">
                <a href="/" class="btn btn-light me-2">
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

  <script>
    function formatAngka(el, targetId) {
      let angka = el.value.replace(/\D/g, '');
      document.getElementById(targetId).value = angka;
      el.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
  </script>

</body>

</html>