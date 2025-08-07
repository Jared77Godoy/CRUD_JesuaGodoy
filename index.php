<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Listado de Estudiantes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php include 'db.php'; ?>

<h1>Listado de Estudiantes</h1>

<a href="crear.php">Agregar nuevo</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Carrera</th>
        <th>Acciones</th>
    </tr>

<?php
$resultado = $conexion->query("SELECT * FROM estudiantes");
while ($fila = $resultado->fetch_assoc()) {
    echo "<tr>
            <td>{$fila['id']}</td>
            <td>{$fila['nombre']}</td>
            <td>{$fila['correo']}</td>
            <td>{$fila['carrera']}</td>
            <td>
                <a href='editar.php?id={$fila['id']}'>Editar</a> | 
                <a href='eliminar.php?id={$fila['id']}'>Eliminar</a>
            </td>
        </tr>";
}
?>
</table>

</body>
</html>
