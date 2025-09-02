<?php
// table.php

// Data array
$data = [
    ["nama" => "Jhuvee", "kelas" => "XIRPL2", "umur" => 17],
    ["nama" => "Anam", "kelas" => "XIRPL2", "umur" => 17],
    ["nama" => "Restu", "kelas" => "XIRPL2", "umur" => 16],
    ["nama" => "Dilla", "kelas" => "XIRPL2", "umur" => 17]
];

// Hitung jumlah data
$jumlah = count($data);

// Awal index
$i = 0;
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Umur</th>
      </tr>";

// Loop dengan while
while ($i < $jumlah) {
    echo "<tr>";
    echo "<td>" . ($i + 1) . "</td>";
    echo "<td>" . $data[$i]["nama"] . "</td>";
    echo "<td>" . $data[$i]["kelas"] . "</td>";
    echo "<td>" . $data[$i]["umur"] . "</td>";
    echo "</tr>";

    $i++;
}

echo "</table>";
?>
