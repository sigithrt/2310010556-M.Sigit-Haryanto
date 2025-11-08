<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Program Studi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: white;
            color: #333;
            min-height: 100vh;
        }
        h1 {
            text-align: center;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            margin-bottom: 30px;
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        thead {
            background-color: #333;
            color: #fff;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            font-weight: bold;
            text-transform: uppercase;
        }
        tbody tr:hover {
            background-color: rgba(0,0,0,0.1);
        }
        tbody tr:nth-child(even) {
            background-color: rgba(255,255,255,0.8);
        }
        tbody tr:nth-child(odd) {
            background-color: rgba(240,240,240,0.8);
        }
    </style>
</head>
<body>
    <table style="width: 80%; margin: 0 auto; border-collapse: collapse; background-color: rgba(255, 255, 255, 0.9); box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden;">
        <thead>
            <tr>
                <th colspan="4" style="text-align: center; padding: 20px; background-color: #333; color: #fff; font-size: 24px;">Program Studi</th>
            </tr>
            <tr>
                <th colspan="4" style="text-align: center; padding: 10px; background-color: #f0f0f0;">
                    <a href="<?php echo site_url('prodi/tambah') ?>" style="display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px;">Tambah Prodi</a>
                </th>
            </tr>
            <tr>
                <th>NO</th>
                <th>Kode Prodi</th>
                <th>Nama Prodi</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
            foreach ($prodi as $row) { ?>
                <tr>
                    <td><?php echo $no++ ?></td>
                    <td><?php echo $row->kode_prodi ?></td>
                    <td><?php echo $row->nama_prodi ?></td>
                    <td>
                        <a href="<?php echo site_url('prodi/edit/' . $row->id_prodi) ?>">Edit</a> |
                        <a href="<?php echo site_url('prodi/hapus/' . $row->id_prodi) ?>">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <img src="<?php echo base_url('1.gif'); ?>" alt="GIF Image" style="display: block; margin: 20px auto; max-width: 100%; height: auto;">
</body>
</html>
