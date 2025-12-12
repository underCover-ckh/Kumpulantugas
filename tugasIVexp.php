<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 04</title>
    <style>
        .container {
            margin-top: 20px;
        }

        .box {
            display: inline-block;
            margin: 2px;
            padding: 15px 20px;
            background-color: yellow;
            border: 2px solid black;
            font-size: 18px;
        }
    </style>

</head>

<body>
    <h3>HARI</h3>
    <div class="container">
        <?php 
            $hari = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];

            foreach ($hari as $h) {
                echo "<div class='box'>$h</div>";
            }
        ?>
    </div>
</body>

</html>