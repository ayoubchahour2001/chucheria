<?php
// histórico_chuches.php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Histórico CSV</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Histórico CSV</h1>

    <div class="nav-buttons">
        <a href="form_chuches.php" class="button">Agregar nueva chuchería</a>
        <a href="ver_chuches.php" class="button">Ver productos DB</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Info</th>
            <th>Precio</th>
        </tr>

        <?php
        $file = fopen("chuches.csv", "r");
        if ($file) {
            while (($row = fgetcsv($file)) !== false) {
                // Asegurarse de que cada columna exista
                $id = isset($row[0]) ? $row[0] : '';
                $nombre = isset($row[1]) ? $row[1] : '';
                $info = isset($row[2]) ? $row[2] : '';
                $precio = isset($row[3]) ? $row[3] : '';

                echo "<tr>
                        <td>{$id}</td>
                        <td>{$nombre}</td>
                        <td>{$info}</td>
                        <td>{$precio}</td>
                      </tr>";
            }
            fclose($file);
        } else {
            echo "<tr><td colspan='4'>No se puede abrir el archivo CSV.</td></tr>";
        }
        ?>
    </table>
</body>
</html>