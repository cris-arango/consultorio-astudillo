<?php
session_start();
require_once '../classes/Usuario.php';
$msg = '';

if ($_POST) {
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $pass = $_POST['pass'];

    if (empty($correo) || empty($pass)) {
        $msg = "Completa todos los campos.";
    } else {
        $u = new Usuario();
        $user = $u->login($correo, $pass);
        if ($user) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['rol'] = $user['rol'];
            header("Location: dashboard.php");
            exit();
        } else {
            $msg = "Correo o contraseña incorrectos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Astudillo y Asociados</title>
    <link rel="stylesheet" href="../styles/styles.css">
</head>
<body>
    <div class="container">
        <h1>Consultorio Jurídico Astudillo y Asociados</h1>
        
        <div class="logo-justicia">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#778da9" width="80" height="80">
                <path d="M12 2L2 12h3v8h14v-8h3L12 2zm0 2.69L18.31 11H16v7H8v-7H5.69L12 4.69z"/>
                <circle cx="12" cy="16" r="2"/>
            </svg>
        </div>

        <h2>Iniciar Sesión</h2>

        <?php if ($msg): ?>
            <div class="alert error"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="POST" class="form">
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="pass" placeholder="Contraseña" required>
            <button type="submit" class="btn-primary">Entrar</button>
        </form>

        <p class="link">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>
</body>
</html>