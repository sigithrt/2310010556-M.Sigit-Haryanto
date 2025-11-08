<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa oleh Nama dan NIM</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: radial-gradient(circle, #ffffff 0%, #0000ff 100%);
            background-size: cover;
            color: #333;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        h1 {
            text-align: center;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            margin-bottom: 30px;
        }
        form {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <form action="<?php echo site_url('mahasiswa/perbaharui/' . $mahasiswa->id_mahasiswa) ?>" method="post">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align: center; padding: 10px; background-color: #333; color: #fff; font-size: 18px;">Form Edit Mahasiswa</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 15px;">
                        <label for="nim">NIM</label>
                        <input type="text" name="nim" id="nim" value="<?php echo $mahasiswa->NIM ?>"><br>

                        <label for="nama_mhs">Nama Mahasiswa</label>
                        <input type="text" name="nama_mhs" id="nama_mhs" value="<?php echo $mahasiswa->nama_mhs ?>"><br>

                        <label for="id_prodi">Program Studi</label>
                        <select name="id_prodi" id="id_prodi" required>
                            <option value="">Pilih Program Studi</option>
                            <?php foreach ($prodi as $ps) : ?>
                                <option value="<?= $ps->id_prodi ?>" <?= $mahasiswa->id_prodi == $ps->id_prodi ? 'selected' : '' ?>>
                                    <?= $ps->nama_prodi ?>
                                </option>
                            <?php endforeach; ?>
                        </select><br>

                        <input type="submit" value="Perbaharui">
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
</body>
</html>
