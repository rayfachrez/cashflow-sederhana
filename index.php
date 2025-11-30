<?php
include 'koneksi.php';

// --- PROSES TAMBAH DATA ---
if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];
    $keterangan = $_POST['keterangan'];
    $jumlah = $_POST['jumlah'];

    $sql = "INSERT INTO transaksi (tanggal, jenis, keterangan, jumlah) VALUES ('$tanggal', '$jenis', '$keterangan', '$jumlah')";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); // Refresh halaman
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// --- PROSES HAPUS DATA ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM transaksi WHERE id=$id");
    header("Location: index.php");
}

// --- HITUNG SALDO ---
$pemasukan = $conn->query("SELECT SUM(jumlah) AS total FROM transaksi WHERE jenis='Masuk'")->fetch_assoc()['total'];
$pengeluaran = $conn->query("SELECT SUM(jumlah) AS total FROM transaksi WHERE jenis='Keluar'")->fetch_assoc()['total'];
$saldo = $pemasukan - $pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Cashflow Sederhana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h2 class="text-center mb-4">💰 Aplikasi Pencatatan Keuangan</h2>

        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Total Pemasukan</div>
                    <div class="card-body">
                        <h5 class="card-title">Rp <?= number_format($pemasukan, 0, ',', '.') ?></h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-header">Total Pengeluaran</div>
                    <div class="card-body">
                        <h5 class="card-title">Rp <?= number_format($pengeluaran, 0, ',', '.') ?></h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Sisa Saldo</div>
                    <div class="card-body">
                        <h5 class="card-title">Rp <?= number_format($saldo, 0, ',', '.') ?></h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Tambah Transaksi Baru</div>
            <div class="card-body">
                <form action="" method="POST" class="row g-3">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label>Jenis</label>
                        <select name="jenis" class="form-select">
                            <option value="Masuk">Pemasukan (+)</option>
                            <option value="Keluar">Pengeluaran (-)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Jumlah (Rp)</label>
                        <input type="number" name="jumlah" class="form-control" placeholder="100000" required>
                    </div>
                    <div class="col-md-3">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Makan siang..." required>
                    </div>
                    <div class="col-12 mt-3">
                        <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>

        <a href="export.php" class="btn btn-success mb-3">📥 Download Laporan (CSV)</a>

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM transaksi ORDER BY tanggal DESC, id DESC");
                        $no = 1;
                        while ($row = $result->fetch_assoc()) {
                            $warna = ($row['jenis'] == 'Masuk') ? 'text-success' : 'text-danger';
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['tanggal'] ?></td>
                                <td><?= $row['keterangan'] ?></td>
                                <td class="<?= $warna ?> fw-bold"><?= $row['jenis'] ?></td>
                                <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="index.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>