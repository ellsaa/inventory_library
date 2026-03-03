<?php
// Function untuk membaca data
function readData()
{
  $file = "inventory.json";
  // Cek file json apakah sudah ada
  if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
  }
  // Membaca data dari inventory.json disimpan ke variabel $data
  $data = file_get_contents($file);
  // mengembalikan nilai berbentuk array dari object
  return json_decode($data, true);
}

// Function untuk menyimpan data
function saveData($data)
{
  file_put_contents(
    "inventory.json",
    json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
  );
}

$errors = [];

if (isset($_POST["tambah"])) {
  // Ambil semua nilai di dalam input
  $judul = $_POST["judul"];
  $penulis = $_POST["penulis"];
  $foto = $_POST["foto"];
  $kategori = $_POST["kategori"];
  $status = $_POST["status"];

  // Validasi Input judul buku
  if ($judul == "") {
    $errors[] = "judul buku wajib diisi.";
  }

  // Validasi Input penulis buku
  if ($penulis == "") {
    $errors[] = "penulis wajib diisi.";
  }

  // Validasi Input untuk url foto
  if ($foto == "") {
    $errors[] = "URL foto wajib diisi.";
  } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
    $errors[] = "Format URL tidak valid.";
  } else {
    // Validasi ekstensi gambar
    $allowedExtensions = ["jpg"];
    // Mendapatkan ekstensi dari sebuah url
    $ext = strtolower(
      pathinfo(
        parse_url($foto, PHP_URL_PATH),
        PATHINFO_EXTENSION
      )
    );

    if (!in_array($ext, $allowedExtensions)) {
      $errors[] = "URL harus berupa file gambar .jpg";
    }
  }

  // Jika tidak ada error simpan data
  if (empty($errors)) {
    // panggil function readData()
    $data = readData();

    $data[] = [
      "id" => time(),
      "judul" => $judul,
      "penulis" => $penulis,
      "foto" => $foto,
      "kategori" => $kategori,
      "status" => $status
    ];

    // simpan data
    saveData($data);
    header("Location: index.php");
    exit;
  }
}

if (isset($_GET["hapus"])) {
  $id = $_GET["hapus"];
  $data = readData();

  $data = array_filter($data, function ($item) use ($id) {
    return $item["id"] != $id;
  });
  saveData(array_values($data));
  header("Location: index.php");
  exit;
}

$data = readData();
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mini Library Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
  <div class="container py-5">
    <h1 class="mb-4">Mini Library Dashboard</h1>
    <h6 class="text-body-secondary">Aplikasi Pendataan Buku Perpustakaan Kelas (SPA + LocalStorage)</h6>

    <div class="card mb-4">
      <div class="card-body">
        <!-- Menampilkan pesan validasi error -->
        <?php if (!empty($errors)) : ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $error) : ?>
                <li><?= $error ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>


    <h4>Tambah Buku Baru</h4>
        <form action="" method="POST">
          <div class="mb-3">
            <input
              type="text" 
              name="judul"
              class="form-control"
              placeholder="Judul Buku" />
          </div>

          <div class="mb-3">
            <input
              type="text" 
              name="penulis"
              class="form-control"
              placeholder="Nama Penulis" />
          </div>

          <div class="mb-3">
            <input
              type="text"
              name="foto"
              class="form-control"
              placeholder="Link Gambar .jpg" />
          </div>

          <div class="mb-3">
            <select name="kategori" class="form-select">
              <option value="Fiksi">Fiksi</option>
              <option value="Nonfiksi">Nonfiksi</option>
              <option value="Pelajaran">Pelajaran</option>
            </select>
          </div>

          <div class="mb-3">
            <select name="status" class="form-select">
              <option value="Tersedia">Tersedia</option>
              <option value="Dipinjam">Dipinjam</option>
            </select>
          </div>

          <button
            type="submit"
            name="tambah"
            class="btn btn-md bg-success text-white w-100">
            Simpan
          </button>

        </form>
      </div>
    </div>

    <div class="mb-4">
      <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
      <button class="btn btn-primary filter-btn" data-filter="Fiksi">Fiksi</button>
      <button class="btn btn-primary filter-btn" data-filter="Nonfiksi">Nonfiksi</button>
      <button class="btn btn-primary filter-btn" data-filter="Pelajaran">Pelajaran</button>
    </div>

    <h4 class="text-body-secondary fw-bold">Daftar Buku</h4>
    <div class="row">
      <?php foreach ($data as $item) : ?>
        <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

          <div class="card h-100 shadow-md">
            <img
              src="<?= $item["foto"] ?>"
              style="height: 200px; object-fit: cover;" />

            <div class="card-body text-center">
              <h5 class="card-title"><?= $item["judul"] ?></h5>
              <p class="text-body-secondary mb-1"><?= $item["penulis"] ?></p>
              <p class="btn btn-info mb-1 text-white"><?= $item["kategori"] ?></p><br>
              <p class="btn btn-success mb-2"><?= $item["status"] ?></p><br>

              <a href="?hapus=<?= $item['id'] ?>"
                class="btn btn-sm btn-danger"
                onclick="return confirm('Yakin ingin menghapus?')">
                Hapus
              </a>
            </div>
          </div>

        </div>
      <?php endforeach; ?>
    </div>

  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script>
    document.querySelectorAll(".filter-btn").forEach((button) => {
      button.addEventListener("click", function() {
        let kategori = this.dataset.filter;

        document.querySelectorAll(".card-item").forEach((card) => {

          if (kategori === "Semua" || card.dataset.kategori === kategori) {
            card.style.display = "block";
          } else {
            card.style.display = "none";
          }

        });
      });
    });
  </script>
</body>

</html>