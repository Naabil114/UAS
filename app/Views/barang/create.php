<!DOCTYPE html>
<html lang="en">

<head>
    <title>Tambah Barang</title>
    <?= $this->include('partials/css') ?>
</head>

<body>

    <div class="container mt-5">
        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="card-body">

                    <h5 class="mb-4">Tambah Barang</h5>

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

                    <form action="<?= base_url('barang/store') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label>Nama Barang</label>
                            <input type="text" name="nama" class="form-control" value="<?= old('nama') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="text" id="harga_view" class="form-control" placeholder="0"
                                oninput="formatAngka(this, 'harga')" required>

                            <input type="hidden" name="harga" id="harga">
                        </div>

                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="text" id="stok_view" class="form-control" placeholder="0"
                                oninput="formatAngka(this, 'stok')" required>

                            <input type="hidden" name="stok" id="stok">
                        </div>


                        <div class="mb-3">
                            <label>Gambar</label>
                            <input type="file" name="gambar" class="form-control">
                            <small class="text-muted">Format: jpg, png, jpeg (Max 2MB)</small>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="/" class="btn btn-light me-2">Kembali</a>
                            <button class="btn btn-primary">Simpan</button>
                        </div>
                    </form>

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