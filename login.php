<?php
session_start();

// Credenciales correctas
$user = "admin";
$pass = "P4ssw0rd";

// Si ya está logueado, ir al índice (solo si existe la variable)
if (isset($_SESSION['login']) && $_SESSION['login'] == "si") {
    header('Location: index.php');
    exit;
}

// Verificar si se enviaron datos (solo si existen)
if (isset($_REQUEST['usuario']) && isset($_REQUEST['clave'])) {
    if ($_REQUEST['usuario'] == $user && $_REQUEST['clave'] == $pass) {
        $_SESSION['login'] = "si";
        header('Location: index.php');
        exit;
    }
}

// Mostrar formulario
?>
Login<br><br>
<form>
Usuario: <input name="usuario"><br><br>
Clave: <input type="password" name="clave"><br><br>
<input type="submit" value="Entrar">
</form>