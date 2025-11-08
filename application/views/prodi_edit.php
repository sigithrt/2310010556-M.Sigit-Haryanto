<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program Studi</title>
</head>
<body>
    <h1>Form Edit Program Studi</h1>
    <form action="<?= site_url('prodi/perbaharui') ?>" method="post">
        <input type="hidden" name="id_prodi" value="<?php echo $prodi->id_prodi ?>">
        <label for="kode_prodi">Kode Prodi</label>
        <input type="text" name="kode_prodi" value="<?php echo $prodi->kode_prodi ?>" required><br>
        <label for="nama_prodi">Nama Prodi</label>
        <input type="text" name="nama_prodi" value="<?php echo $prodi->nama_prodi ?>" required><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>
