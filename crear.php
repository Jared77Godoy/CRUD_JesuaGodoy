<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Agregar Estudiante</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php include 'db.php'; ?>

<h1>Agregar Nuevo Estudiante</h1>

<a href="index.php">Volver al listado</a>

<form action="crear.php" method="post">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" required>

    <label for="correo">Correo:</label>
    <input type="email" name="correo" id="correo" required>

    <label for="carrera">Carrera:</label>
    <input type="text" name="carrera" id="carrera" required>

    <input type="submit" value="Guardar">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $carrera = $_POST['carrera'];

    $sql = "INSERT INTO estudiantes (nombre, correo, carrera)
            VALUES ('$nombre', '$correo', '$carrera')";

    if ($conexion->query($sql)) {
        echo "<p>✅ Registro guardado correctamente.</p>";
    } else {
        echo "<p>❌ Error: " . $conexion->error . "</p>";
    }
}
?>

</body>
</html>
