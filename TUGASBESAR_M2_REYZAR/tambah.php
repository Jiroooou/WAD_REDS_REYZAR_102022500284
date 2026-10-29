<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Rental</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Form Tambah Penyewaan Mobil</h2>
    <form action="proses-tambah.php" method="POST">
        <div class="form-group">
            <label>Nama Penyewa:</label>
            <input type="text" name="nama_penyewa" required>
        </div>
        <div class="form-group">
            <label>Pilihan Mobil:</label>
            <select name="mobil" required>
                <option value="">-- Pilih Mobil --</option>
                <option value="Avanza">Toyota Avanza</option>
                <option value="Xenia">Daihatsu Xenia</option>
                <option value="Brio">Honda Brio</option>
                <option value="Innova">Toyota Innova</option>
            </select>
        </div>
        <div class="form-group">
            <label>Durasi (Hari):</label>
            <input type="number" name="durasi" min="1" required>
        </div>
        <div class="form-group">
            <label>Tanggal Rental:</label>
            <input type="date" name="tanggal" required>
        </div>
        <button type="submit" name="simpan">Simpan Data</button>
    </form>
    <br>
    <a href="index.php">Kembali ke Beranda</a>
</div>
</body>
</html>