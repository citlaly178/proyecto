<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alumno = trim($_POST['id_alumno']);
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $edad = isset($_POST['edad']) && $_POST['edad'] !== '' ? (int)$_POST['edad'] : null;
    $fecha_nacimiento = !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null;


    if ($id_alumno === '' || $nombre === '' || $apellidos === '') {
        echo "<script>alert('ID, nombre y apellidos son obligatorios.'); window.history.back();</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO alumnos (id_alumno, nombre, apellidos, edad, fecha_nacimiento) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Error en preparación: " . $conn->error);
    }
    $stmt->bind_param("sssds", $id_alumno, $nombre, $apellidos, $edad, $fecha_nacimiento);
    

    if ($edad === null) {
        $stmt->bind_param("sssss", $id_alumno, $nombre, $apellidos, $edad, $fecha_nacimiento);
    }
    $stmt = $conn->prepare("INSERT INTO alumnos (id_alumno, nombre, apellidos, edad, fecha_nacimiento) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) { die("Error prepare: " . $conn->error); }

    if ($edad === null) {
        
        $edad_param = null;
        $stmt->bind_param("sssis", $id_alumno, $nombre, $apellidos, $edad_param, $fecha_nacimiento);
    } else {
        $stmt->bind_param("sssis", $id_alumno, $nombre, $apellidos, $edad, $fecha_nacimiento);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Alumno insertado correctamente'); window.location='alumnos_listar.php';</script>";
    } else {
    
        $err = $conn->error;
        echo "<script>alert('Error al insertar: " . addslashes($err) . "'); window.history.back();</script>";
    }
    $stmt->close();
    $conn->close();
} else {
    header("Location: alumnos_insertar.php");
    exit;
}
?>
