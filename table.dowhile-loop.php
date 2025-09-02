<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Table Do While Loop</title>
    <style>
        table {
            border-collapse: collapse;
            width: 300px;
            text-align: center;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>
<body>

<h2> Table Do While Loop PHP</h2>

<table>
    <tr>
        <th>No</th>
        <th>Hasil Kuadrat</th>
    </tr>
    <?php
    $i = 1;
    do {
        echo "<tr>";
        echo "<td>$i</td>";
        echo "<td>" . ($i * $i) . "</td>";
        echo "</tr>";
        $i++;
    } while ($i <= 20);
    ?>
</table>

</body>
</html>
