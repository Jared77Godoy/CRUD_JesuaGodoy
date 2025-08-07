<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Editar Estudiante</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php
include 'db.php';

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $carrera = $_POST['carrera'];

    $sql = "UPDATE estudiantes SET nombre='$nombre', correo='$correo', carrera='$carrera' WHERE id=$id";
    if ($conexion->query($sql)) {
        echo "<p>✅ Registro actualizado correctamente.</p>";
        echo "<a href='index.php'>Volver al listado</a>";
    } else {
        echo "<p>❌ Error: " . $conexion->error . "</p>";
    }
} else {
    $res = $conexion->query("SELECT * FROM estudiantes WHERE id=$id");
    $data = $res->fetch_assoc();
?>

<h1>Editar Estudiante</h1>
<a href="index.php">Volver al listado</a>

<form method="post">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" value="<?= $data['nombre'] ?>" required>

    <label for="correo">Correo:</label>
    <input type="email" name="correo" id="correo" value="<?= $data['correo'] ?>" required>

    <label for="carrera">Carrera:</label>
    <input type="text" name="carrera" id="carrera" value="<?= $data['carrera'] ?>" required>

    <input type="submit" value="Actualizar">
</form>

<?php } ?>

</body>
</html>
