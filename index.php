
<?php
require 'koneksi.php';

// CREATE DAN UPDATE
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'] ?? '';
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $kategori = $_POST['kategori'];
    $tahun = (int) $_POST['tahun'];
    $stok = (int) $_POST['stok'];

    if ($judul == '' || $penulis == '' ||
        $kategori == '' || $tahun < 1 || $stok < 0) {
        die("Data tidak valid!");
    }

    if ($id == '') {

        $sql = "INSERT INTO buku
                (judul, penulis, kategori, tahun, stok)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $koneksi->prepare($sql);
        $stmt->execute([
            $judul, $penulis, $kategori, $tahun, $stok
        ]);

    } else {

        $sql = "UPDATE buku SET
                judul=?, penulis=?, kategori=?,
                tahun=?, stok=?
                WHERE id=?";

        $stmt = $koneksi->prepare($sql);
        $stmt->execute([
            $judul, $penulis, $kategori,
            $tahun, $stok, $id
        ]);

    }

    header("Location: index.php");
    exit;
}

// DELETE
if (isset($_GET['hapus'])) {

    $stmt = $koneksi->prepare(
        "DELETE FROM buku WHERE id=?"
    );

    $stmt->execute([(int) $_GET['hapus']]);

    header("Location: index.php");
    exit;
}

// DATA UNTUK EDIT
$edit = null;

if (isset($_GET['edit'])) {

    $stmt = $koneksi->prepare(
        "SELECT * FROM buku WHERE id=?"
    );

    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);

}

// READ
$stmt = $koneksi->query(
    "SELECT * FROM buku ORDER BY id DESC"
);

$buku = $stmt->fetchAll(PDO::FETCH_ASSOC);

// TOTAL DATA
$totalBuku = count($buku);
$totalStok = array_sum(array_column($buku, 'stok'));

$kategori = array_unique(
    array_column($buku, 'kategori')
);

function aman($data) {
    return htmlspecialchars(
        (string) $data,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perpustakaan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            📚 Perpustakaan Digital
        </a>
    </div>
</nav>

<div class="container mt-4">

    <h2 class="fw-bold">Dashboard Perpustakaan</h2>

    <p class="text-muted">
        Sistem pengelolaan koleksi buku perpustakaan.
    </p>

    <!-- Statistik -->
    <div class="row mb-4 mt-4">

        <div class="col-md-4 mb-3">
            <div class="card statistik">
                <div class="card-body">
                    <h6>Total Buku</h6>
                    <h2><?= $totalBuku ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card statistik">
                <div class="card-body">
                    <h6>Total Stok</h6>
                    <h2><?= $totalStok ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card statistik">
                <div class="card-body">
                    <h6>Kategori Buku</h6>
                    <h2><?= count($kategori) ?></h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Form -->
    <div class="card mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">
                <?= $edit ? 'Edit Buku' : 'Tambah Buku Baru' ?>
            </h5>

            <form method="POST">

                <input type="hidden" name="id"
                value="<?= aman($edit['id'] ?? '') ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" name="judul"
                        class="form-control" required
                        value="<?= aman($edit['judul'] ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="penulis"
                        class="form-control" required
                        value="<?= aman($edit['penulis'] ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>

                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih kategori</option>

                            <?php
                            $pilihan = [
                                'Novel', 'Pendidikan',
                                'Teknologi', 'Sejarah', 'Komik'
                            ];

                            foreach ($pilihan as $p):
                            ?>

                            <option value="<?= aman($p) ?>"
                            <?= (($edit['kategori'] ?? '') == $p)
                                ? 'selected' : '' ?>>
                                <?= aman($p) ?>
                            </option>

                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun"
                        class="form-control" min="1" max="2100"
                        required
                        value="<?= aman($edit['tahun'] ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok"
                        class="form-control" min="0"
                        required
                        value="<?= aman($edit['stok'] ?? '') ?>">
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    <?= $edit ? 'Update Buku' : 'Tambah Buku' ?>
                </button>

                <?php if ($edit): ?>
                    <a href="index.php" class="btn btn-secondary">
                        Batal
                    </a>
                <?php endif; ?>

            </form>
        </div>
    </div>

    <!-- Tabel Buku -->
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Daftar Koleksi Buku</h5>

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($buku) > 0): ?>

                            <?php foreach ($buku as $i => $b): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= aman($b['judul']) ?></td>
                                <td><?= aman($b['penulis']) ?></td>
                                <td><?= aman($b['kategori']) ?></td>
                                <td><?= aman($b['tahun']) ?></td>
                                <td><?= aman($b['stok']) ?></td>

                                <td>
                                    <a href="?edit=<?= $b['id'] ?>"
                                    class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <a href="?hapus=<?= $b['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data buku.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

<footer class="text-center mt-5 mb-3">
    <p>© 2026 Perpustakaan Digital</p>
</footer>

</body>
</html>
