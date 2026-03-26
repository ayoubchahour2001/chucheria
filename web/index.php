
<?php
// Incluimos la conexión a la base de datos
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Examen Chuches CHAHOUR AYOUB</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
        }
        h1 {
            color: #ff4500;
        }
        a {
            text-decoration: none;
            color: white;
            background-color: #ff6347;
            padding: 10px 15px;
            border-radius: 5px;
            margin-right: 10px;
        }
        a:hover {
            background-color: #ff7f50;
        }
    </style>
</head>
<body>
    <h1>Chucherías</h1>

    <p>Sistema de gestión de chucherías.</p>

    <h2>Opciones:</h2>
    <ul>
        <li><a href="form_chuches.php">Agregar nueva chuchería</a></li>
    </ul>
    
    <!-- <ul>
        <li><a href="form_chuches.php">Agregar nueva chuchería</a></li>
    </ul> -->
    
</body>
</html>