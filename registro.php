<?php
session_start();
require_once '../classes/Usuario.php';
$msg = '';
$exito = false;

if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $pass   = $_POST['pass'];
    $rol    = $_POST['rol'] ?? 'abogado';

    if (!isset($_SESSION['captcha']) || trim($_POST['captcha']) !== strval($_SESSION['captcha'])) {
        $msg = "CAPTCHA incorrecto. Intenta de nuevo.";
    } else {
        unset($_SESSION['captcha']);

        if (empty($nombre) || empty($correo) || empty($pass)) {
            $msg = "Todos los campos son obligatorios.";
        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $msg = "Correo electrónico inválido.";
        } elseif (strlen($pass) < 6) {
            $msg = "La contraseña debe tener al menos 6 caracteres.";
        } else {
            $u = new Usuario();

            if ($u->correoExiste($correo)) {
                $msg = "Este correo ya está registrado.";
            } elseif ($u->nombreExiste($nombre)) {
                $msg = "Este nombre ya está registrado. Elige otro.";
            } else {
                $u->nombre = $nombre;
                $u->correo = $correo;
                $u->contraseña = $pass;
                $u->rol = $rol;

                if ($u->registrar()) {
                    $msg = "¡Registro exitoso! Ya puedes iniciar sesión.";
                    $exito = true;
                } else {
                    $msg = "Error al registrar. Intenta más tarde.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Astudillo y Asociados</title>
    <link rel="stylesheet" href="../styles/styles.css">
</head>
<body>
    <div class="container">
        <h1>Consultorio Jurídico Astudillo y Asociados</h1>
        
        <div class="logo-justicia">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#778da9" width="70" height="70">
                <path d="M12 2L2 12h3v8h14v-8h3L12 2zm0 2.69L18.31 11H16v7H8v-7H5.69L12 4.69z"/>
                <circle cx="12" cy="16" r="2"/>
            </svg>
        </div>

        <h2>Crear Cuenta</h2>

        <?php if ($msg): ?>
            <div class="alert <?= $exito ? 'success' : 'error' ?>">
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form">
            <input type="text" name="nombre" placeholder="Nombre completo" value="<?= $_POST['nombre'] ?? '' ?>" required>
            <input type="email" name="correo" placeholder="Correo electrónico" value="<?= $_POST['correo'] ?? '' ?>" required>
            <input type="password" name="pass" placeholder="Contraseña (mín. 6)" required minlength="6">
            
            <select name="rol" required>
                <option value="abogado">Abogado</option>
                <option value="secretaria">Secretaria</option>
                <option value="admin">Administrador</option>
            </select>

            <div class="captcha">
                <img src="captcha.php?t=<?= time() ?>" id="captchaImg" alt="CAPTCHA">
                <button type="button" onclick="refreshCaptcha()" class="refresh">Refresh</button>
                <input type="text" name="captcha" placeholder="?" required class="captcha-input" autocomplete="off">
            </div>

            <button type="submit" class="btn-primary">Registrarse</button>
        </form>

        <p class="link">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
    </div>

    <script>
        function refreshCaptcha() {
            document.getElementById('captchaImg').src = 'captcha.php?t=' + new Date().getTime();
            document.querySelector('input[name="captcha"]').value = '';
        }
    </script>
</body>
</html>