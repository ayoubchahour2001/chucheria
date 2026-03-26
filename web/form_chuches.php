<?php
include 'db_connect.php';
$message = "";

// Crear carpeta logs si no existe
if (!file_exists('logs')) mkdir('logs', 0777, true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = trim($_POST['id']);
    $nombre = $_POST['nombre'];
    $info   = $_POST['info'];
    $precio = $_POST['precio'];

    // Guardar en CSV
    $file = fopen("chuches.csv", "a");
    fputcsv($file, [$id ?: "AUTO", $nombre, $info, $precio]);
    fclose($file);

    if ($id === "") {
        // INSERT
        $stmt = $conn->prepare("INSERT INTO chuches (Nombre, Info, Precio) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $nombre, $info, $precio);
        if ($stmt->execute()) {
            $message = "Chuchería añadida correctamente!";
            error_log("[DEBUG] Insert exitoso: $nombre, $info, $precio\n", 3, "logs/app.log");
        } else {
            $message = "Error: " . $stmt->error;
            error_log("[ERROR] Error insert: " . $stmt->error . "\n", 3, "logs/app.log");
        }
        $stmt->close();
    } else {
        // UPDATE
        $stmt = $conn->prepare("UPDATE chuches SET Nombre = ?, Info = ?, Precio = ? WHERE id = ?");
        $stmt->bind_param("ssdi", $nombre, $info, $precio, $id);
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $message = "Chuchería con ID $id actualizada correctamente!";
                error_log("[DEBUG] Update ID $id exitoso: $nombre, $info, $precio\n", 3, "logs/app.log");
            } else {
                $message = "No se encontró registro con ID $id.";
                error_log("[ERROR] Update no encontrado ID $id\n", 3, "logs/app.log");
            }
        } else {
            $message = "Error: " . $stmt->error;
            error_log("[ERROR] Error update ID $id: " . $stmt->error . "\n", 3, "logs/app.log");
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Agregar / Editar Chuchería</title>
</head>
<body>
    <h1>Agregar / Editar Chuchería</h1>
    <?php if ($message) echo "<p>$message</p>"; ?>
    <form method="post" action="">
        <label>ID (opcional para editar):</label><br>
        <input type="number" name="id" placeholder="Dejar vacío para nuevo"><br><br>

        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Información alimentaria:</label><br>
        <input type="text" name="info" required><br><br>

        <label>Precio:</label><br>
        <input type="number" step="0.01" name="precio" max="999.99" required><br><br>

        <input type="submit" value="Guardar">
    </form>
    <br>
    <div class="nav-buttons">
        <a href="form_chuches.php" class="button">Agregar Chuchería</a>
        <a href="ver_chuches.php" class="button">Ver Productos</a>
        <a href="historico_chuches.php" class="button">Ver Histórico CSV</a>
    </div>
</body>
</html>