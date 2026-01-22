<!DOCTYPE html>
<html lang="en">

<head>
  <title>All form</title>
  <?= $this->include('partials/css') ?>
</head>

<body>

  <div class="container mt-5">
    <div class="col-md-6 mx-auto">
      <div class="card bg-light shadow-sm bg-secondary bg-opacity-10">
        <div class="card-body" >

          <h5 class="mb-4">All Form</h5>
          <form action="" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <!-- Text -->
            <div class="mb-3">
              <label class="form-label">Text</label>
              <input type="text" name="text" class="form-control" placeholder="Text">
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Email">
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" placeholder="Password">
            </div>

            <!-- Number -->
            <div class="mb-3">
              <label class="form-label">Number</label>
              <input type="number" name="number" class="form-control">
            </div>

            <!-- Tel -->
            <div class="mb-3">
              <label class="form-label">Telephone</label>
              <input type="tel" name="tel" class="form-control">
            </div>

            <!-- URL -->
            <div class="mb-3">
              <label class="form-label">URL</label>
              <input type="url" name="url" class="form-control">
            </div>

            <!-- Date -->
            <div class="mb-3">
              <label class="form-label">Date</label>
              <input type="date" name="date" class="form-control">
            </div>

            <!-- Time -->
            <div class="mb-3">
              <label class="form-label">Time</label>
              <input type="time" name="time" class="form-control">
            </div>

            <!-- Datetime-local -->
            <div class="mb-3">
              <label class="form-label">Datetime</label>
              <input type="datetime-local" name="datetime" class="form-control">
            </div>

            <!-- Month -->
            <div class="mb-3">
              <label class="form-label">Month</label>
              <input type="month" name="month" class="form-control">
            </div>

            <!-- Week -->
            <div class="mb-3">
              <label class="form-label">Week</label>
              <input type="week" name="week" class="form-control">
            </div>

            <!-- Color -->
            <div class="mb-3">
              <label class="form-label">Color</label>
              <input type="color" name="color" class="form-control form-control-color">
            </div>

            <!-- Range -->
            <div class="mb-3">
              <label class="form-label">Range</label>
              <input type="range" name="range" class="form-range">
            </div>

            <!-- File -->
            <div class="mb-3">
              <label class="form-label">File</label>
              <input type="file" name="file" class="form-control">
            </div>

            <!-- Textarea -->
            <div class="mb-3">
              <label class="form-label">Textarea</label>
              <textarea name="textarea" class="form-control" rows="3"></textarea>
            </div>

            <!-- Select -->
            <div class="mb-3">
              <label class="form-label">Select</label>
              <select name="select" class="form-select">
                <option value="">-- Pilih --</option>
                <option value="1">Option 1</option>
                <option value="2">Option 2</option>
              </select>
            </div>

            <!-- Radio -->
            <div class="mb-3">
              <label class="form-label">Radio</label><br>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="radio" value="1">
                <label class="form-check-label">Pilihan 1</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="radio" value="2">
                <label class="form-check-label">Pilihan 2</label>
              </div>
            </div>

            <!-- Checkbox -->
            <div class="mb-3">
              <label class="form-label">Checkbox</label><br>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="checkbox[]" value="A">
                <label class="form-check-label">A</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="checkbox[]" value="B">
                <label class="form-check-label">B</label>
              </div>
            </div>

            <!-- Hidden -->
            <input type="hidden" name="hidden" value="hidden_value">

            <div class="d-flex justify-content-end">
              <a href="/" class="btn btn-light me-2">Kembali</a>
              <button class="btn btn-primary">Simpan</button>
            </div>
          </form>


        </div>
      </div>
    </div>
  </div>





</body>

</html>