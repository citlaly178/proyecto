<?php
// alumnos_eliminar.php
require 'conexion.php';

if (!isset($_GET['id'])) {
    header("Location: alumnos_listar.php");
    exit;
}
$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM alumnos WHERE id_alumno = ?");
if (!$stmt) { die("Error prepare: " . $conn->error); }
$stmt->bind_param("s", $id);
if ($stmt->execute()) {
    echo "<script>alert('Alumno eliminado'); window.location='alumnos_listar.php';</script>";
} else {
    echo "<script>alert('Error al eliminar'); window.location='alumnos_listar.php';</script>";
}
$stmt->close();
$conn->close();
?>
