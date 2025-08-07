<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM estudiantes WHERE id=$id";
if ($conexion->query($sql)) {
    echo "Registro eliminado. <a href='index.php'>Volver</a>";
} else {
    echo "Error: " . $conexion->error;
}
?>