<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset='UTF-8'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas5</title>
</head>
<body>
    <h2>Data Siswa</h2>

    <?php
    $orang = [
        [
            'NIS' => '00001',
            'Nama' => 'Aiden Fansyson',
            'Alamat' => 'JL, Situ Sipatahunan',
            'No.Telp' => '083145678901',
            'JK' => 'Man',
        ],
        [
            'NIS' => '00002',
            'Nama' => 'Fyan Syofiana',
            'Alamat' => 'JL, Situ Sipatahunan',
            'No.Telp' => '083145678909',
            'JK' => 'Man',
        ],
        [
            'NIS' => '00003',
            'Nama' => 'Aitana',
            'Alamat' => 'JL, Situ Sipatahunan',
            'No.Telp' => '083145678906',
            'JK' => 'Woman',
        ],
        [
            'NIS' => '00004',
            'Nama' => 'Ela Taubert',
            'Alamat' => 'JL, Situ Sipatahunan',
            'No.Telp' => '083145678904',
            'JK' => 'Woman',
        ],
    ];
    ?>

    <?php foreach($orang as $org) : ?>
        <div style="border:1px solid #ccc; padding:10px; margin:10px 0;">
            <p><b>NIS:</b> <?php echo $org['NIS']; ?></p>
            <p><b>Nama:</b> <?php echo $org['Nama']; ?></p>
            <p><b>Alamat:</b> <?php echo $org['Alamat']; ?></p>
            <p><b>No. Telp:</b> <?php echo $org['No.Telp']; ?></p>
            <p><b>Jenis Kelamin:</b> <?php echo $org['JK']; ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>