// --- KODE LAMA (DEFAULT KOMA) ---
// fputcsv($output, array('No', 'Tanggal', ...));

// --- KODE BARU (PAKAI TITIK KOMA) ---
// Tambahkan parameter delimiter ';' di akhir fungsi fputcsv

// Header
fputcsv($output, array('No', 'Tanggal', 'Jenis', 'Keterangan', 'Jumlah'), ';');

// Loop Data
while ($row = $result->fetch_assoc()) {
fputcsv($output, array(
$no++,
$row['tanggal'],
$row['jenis'],
$row['keterangan'],
$row['jumlah']
), ';'); // <--- Perhatikan tanda titik koma di sini
    }