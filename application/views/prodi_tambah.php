<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Program Studi</title>
</head>
<body>
    <h1>Form Tambah Program Studi</h1>
    <form action="<?= site_url('prodi/simpan') ?>" method="post">
        <label for="kode_prodi">Kode Prodi</label>
        <input type="text" name="kode_prodi" required><br>
        <label for="nama_prodi">Nama Prodi</label>
        <input type="text" name="nama_prodi" required><br>
        <input type="submit" value="Simpan">
    </form>
</body>
</html>
