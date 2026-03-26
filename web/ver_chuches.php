<?php
include 'db_connect.php';
$message = "";

// Eliminar si viene ?delete_id=ID
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM chuches WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = "Chuchería ID $delete_id eliminada!";
        error_log("[DEBUG] Delete ID $delete_id exitoso\n", 3, "logs/app.log");
    } else {
        $message = "Error al eliminar: " . $stmt->error;
        error_log("[ERROR] Error delete ID $delete_id: " . $stmt->error . "\n", 3, "logs/app.log");
    }
    $stmt->close();
}

// Consultar todos los productos
$result = $conn->query("SELECT * FROM chuches");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Lista de Chucherías</title>
</head>
<body>
    <h1>Lista de Chucherías</h1>
    <?php if ($message) echo "<p>$message</p>"; ?>
    <a href="form_chuches.php">Agregar nueva chuchería</a>
    <br><br>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Info</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['Nombre']); ?></td>
            <td><?php echo htmlspecialchars($row['Info']); ?></td>
            <td><?php echo $row['Precio']; ?></td>
            <td>
                <a href="form_chuches.php?id=<?php echo $row['id']; ?>">Editar</a> |
                <a href="ver_chuches.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('¿Eliminar este producto?');">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>