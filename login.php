<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "ejemplo";
$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);

if (!$enlace) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
}

session_start();

if (isset($_POST['entrar'])) {
    $user = $_POST['usuario'];
    $pass = $_POST['clave'];

    $consulta = "SELECT * FROM usuarios WHERE usuario = '$user' AND clave = '$pass'";
    $resultado = mysqli_query($enlace, $consulta);

    if (mysqli_num_rows($resultado) > 0) {
        $_SESSION['usuario'] = $user;
        header("Location: ejemplo.php");
        exit;
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventario</title>
    <link rel="stylesheet" href="stylesst.css">
    <style>
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #7b7a7bff, #f4f4f4ff);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Arial', sans-serif;
        }

        .login-container {
            background: #f5f5f5;
            padding: 40px 60px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            text-align: center;
            width: 350px;
        }

        .login-container h2 {
            color: #333;
            margin-bottom: 25px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #ccc;
            border-radius: 10px;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #e6c200;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #a9a9a9;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: black;
        }

        button {
            width: 100%;
            background-color: #e6c200;
            color: black;
            border: none;
            padding: 10px;
            border-radius: 10px;
            font-size: 15px;
            margin-top: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: black;
            color: white;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Iniciar sesión</h2>
        <form method="POST" action="">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="clave" placeholder="Contraseña" required>
            <input type="submit" name="entrar" value="Entrar">
        </form>
        <button onclick="window.location.href='index.html'">Volver al inicio</button>
    </div>
</body>
</html>
