<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Hapus Mahasiswa</title>
</head>
<body>
    <h1>Konfirmasi Hapus Mahasiswa</h1>
    <p>Apakah Anda yakin ingin menghapus mahasiswa ini?</p>
    <p>NIM: <?php echo $mahasiswa->NIM; ?></p>
    <p>Nama: <?php echo $mahasiswa->nama_mhs; ?></p>
    <form action="<?php echo site_url('mahasiswa/hapus/' . $mahasiswa->id_mahasiswa); ?>" method="post">
        <input type="submit" value="Ya, Hapus">
    </form>
    <a href="<?php echo site_url('mahasiswa'); ?>">Batal</a>
</body>
</html>
