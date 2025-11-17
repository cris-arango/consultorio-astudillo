<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Astudillo y Asociados</title>
    <link rel="stylesheet" href="../styles/styles.css">
</head>
<body>
    <div class="container">
        <h1>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></h1>
        <p class="role">Rol: <strong><?= ucfirst($_SESSION['rol']) ?></strong></p>
        <p class="info">Consultorio Jurídico Astudillo y Asociados</p>
        <a href="logout.php" class="btn-danger">Cerrar Sesión</a>
    </div>
</body>
</html>