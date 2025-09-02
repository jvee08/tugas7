<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background: #4CAF50;
            color: white;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #f1f1f1;
        }
    </style>
</head>
<body>

<h2>Daftar harga pet gag</h2>

<table>
    <tr>
        <th>No Barang</th>
        <th>Nama Barang</th>
        <th>Harga</th>
    </tr>
    <?php
    // Data Barang
    $namaBarang = ["Raccon", "DiscoBee", "Spino", "Df", "Goldenlab"];
    $hargaBarang = [7500000, 150000, 300000, 250000, 100000];

    // Perulangan dengan for
    for ($i = 0; $i < count($namaBarang); $i++) {
        echo "<tr>";
        echo "<td>" . ($i+1) . "</td>";
        echo "<td>" . $namaBarang[$i] . "</td>";
        echo "<td>Rp " . number_format($hargaBarang[$i], 0, ',', '.') . "</td>";
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>

