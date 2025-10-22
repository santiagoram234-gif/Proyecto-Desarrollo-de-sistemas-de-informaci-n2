<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "ejemplo";

$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);
if(!$enlace) die("Error de conexión: " . mysqli_connect_error());
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eliminar Activo</title>
</head>
<body>

<h2>Eliminar Activo</h2>
<form action="#" method="post">
    <input type="number" name="codigo" placeholder="Código del activo a eliminar" required>
    <input type="submit" name="eliminar" value="Eliminar">
</form>

<?php
if(isset($_POST['eliminar'])){
    $codigo = $_POST['codigo'];

    // Preparar y ejecutar consulta para eliminar
    $stmt = mysqli_prepare($enlace, "DELETE FROM activos WHERE codigo = ?");
    mysqli_stmt_bind_param($stmt, "i", $codigo);
    if(mysqli_stmt_execute($stmt)){
        echo "<p>Activo con código $codigo eliminado correctamente.</p>";
    } else {
        echo "<p>Error al eliminar el activo.</p>";
    }
}
?>

</body>
</html>
