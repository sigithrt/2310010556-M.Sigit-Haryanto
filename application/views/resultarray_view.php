<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Mahasiswa oleh Nama dan NIM</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: radial-gradient(circle, #ffffff 0%, #0000ff 100%);
            background-size: cover;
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
    <h1>Selamat Datang di web Nama Metode Result Array</h1>

    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>NIM</th>
                <th>Nama</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($resultarray as $row) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['NIM']; ?></td>
                    <td><?php echo $row['nama_mhs']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
