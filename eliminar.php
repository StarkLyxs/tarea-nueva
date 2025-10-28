<?php
session_start();

$host = "192.168.1.72";
$user = "root";
$password = "kurimomos2008";
$database = "equipo_db";

$conexion = new mysqli($host, $user, $password, $database);

if (isset($_POST['eliminar'])) {
    $idEliminar = intval($_POST['id']);
    if ($conexion->query("DELETE FROM personas WHERE ID=$idEliminar")) {
        $_SESSION['msg'] = "✅ Usuario eliminado correctamente";
    } else {
        $_SESSION['msg'] = "❌ Error al eliminar";
    }
}

header("Location: index.php");
exit;
?>