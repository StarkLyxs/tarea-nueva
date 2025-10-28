<?php
session_start();

$host = "localhost";
$user = "root";
$password = "kurimomos2008";
$database = "equipo_db";

$conexion = new mysqli($host, $user, $password, $database);
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

if (isset($_POST["registrar"])) {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $rol = $conexion->real_escape_string($_POST['rol']);
    $numeroControl = $conexion->real_escape_string($_POST['numeroControl']);
    $passwordUser = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $foto = "";
    if (!empty($_FILES['foto']['name'])) {
        $carpeta = "uploads/";
        if (!file_exists($carpeta)) {
            mkdir($carpeta, 0777, true);
        }
        $foto = $carpeta . basename($_FILES["foto"]["name"]);
        move_uploaded_file($_FILES["foto"]["tmp_name"], $foto);
    }

    $check = $conexion->query("SELECT * FROM personas WHERE NumeroControl='$numeroControl'");
    if ($check->num_rows > 0) {
        $mensaje = " El número de control ya está registrado";
    } else {
        $sql = "INSERT INTO personas (Nombre, Rol, NumeroControl, Foto) 
                VALUES ('$nombre', '$rol', '$numeroControl', '$foto')";
        if ($conexion->query($sql)) {
            $_SESSION['usuario'] = $nombre;
            $_SESSION['numeroControl'] = $numeroControl;
            header("Location: index.php"); 
            exit;
        } else {
            $mensaje = "Error al registrar: " . $conexion->error;
        }
    }
}

if (isset($_POST["login"])) {
    $numeroControl = $conexion->real_escape_string($_POST['numeroControl']);
    $sql = "SELECT * FROM personas WHERE NumeroControl='$numeroControl' LIMIT 1";
    $res = $conexion->query($sql);
    if ($res->num_rows > 0) {
        $fila = $res->fetch_assoc();
        $_SESSION['usuario'] = $fila['Nombre'];
        $_SESSION['numeroControl'] = $fila['NumeroControl'];
        header("Location: index.php");
        exit;
    } else {
        $mensaje = " Número de control no encontrado";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<?php if (!isset($_SESSION['usuario'])): ?>
    <h1>Bienvenido</h1>
    <p><?= isset($mensaje) ? $mensaje : "" ?></p>

    <form method="POST">
        <h3>Iniciar Sesión</h3>
        <input type="text" name="numeroControl" placeholder="Número de control" required><br>
        <button type="submit" name="login">Entrar</button>
    </form>

    <form method="POST" enctype="multipart/form-data">
        <h3>Registrar Usuario</h3>
        <input type="text" name="nombre" placeholder="Nombre" required><br>
        <input type="text" name="rol" placeholder="Rol" required><br>
        <input type="text" name="numeroControl" placeholder="Número de control" required><br>
        <input type="password" name="password" placeholder="Contraseña" required><br>
        <input type="file" name="foto" accept="image/*"><br>
        <button type="submit" name="registrar">Registrar</button>
    </form>

<?php else: ?>
    <h1>Bienvenido, <?= $_SESSION['usuario'] ?> </h1>
    <a href="?logout=1" class="logout-btn">Cerrar sesión</a>

    <?php if (isset($_SESSION['msg'])): ?>
    <p class="mensaje-exito"><?= $_SESSION['msg'] ?></p>
    <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <h2>Usuarios registrados</h2>
    <table>
        <tr>
            <th colspan="6" class="titulo-tabla">Enterprise company</th>    
        </tr>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Rol</th>
            <th>Número de Control</th>
            <th>Foto</th>
            <th>Acción</th>
        </tr>
        <?php
        $resultado = $conexion->query("SELECT * FROM personas");
        while ($fila = $resultado->fetch_assoc()):
        ?>
        <tr>
            <td><?= $fila["ID"] ?></td>
            <td><a href="https://www.google.com/search?q=<?= urlencode($fila['Nombre']) ?>" target="_blank"><?= htmlspecialchars($fila["Nombre"]) ?></a></td>
            <td><?= htmlspecialchars($fila["Rol"]) ?></td>
            <td><?= htmlspecialchars($fila["NumeroControl"]) ?></td>
            <td>
                <?php if (!empty($fila['Foto'])): ?>
                    <img src="<?= htmlspecialchars($fila['Foto']) ?>" width="80" height="80">
                <?php else: ?>
                    Sin foto
                <?php endif; ?>
            </td>
            <td>
                <form method="POST" action="eliminar.php">
                    <input type="hidden" name="id" value="<?= $fila['ID'] ?>">
                    <button type="submit" name="eliminar" class="eliminar-btn" onclick="return confirm('¿Seguro que quieres borrarlo?');">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>
</body>
</html>
