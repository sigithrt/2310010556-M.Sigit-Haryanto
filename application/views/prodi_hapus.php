<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Program Studi</title>
</head>
<body>
    <h1>Konfirmasi Hapus Program Studi</h1>
    <p>Apakah Anda yakin ingin menghapus program studi berikut?</p>
    <p>Kode Prodi: <?php echo $prodi->kode_prodi ?></p>
    <p>Nama Prodi: <?php echo $prodi->nama_prodi ?></p>
    <form action="<?= site_url('prodi/hapus/' . $prodi->id_prodi) ?>" method="post">
        <input type="submit" value="Hapus">
        <a href="<?php echo site_url('prodi') ?>">Batal</a>
    </form>
</body>
</html>
