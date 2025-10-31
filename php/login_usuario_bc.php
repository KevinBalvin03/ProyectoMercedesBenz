<?php

session_start();

include 'conexion_bc.php';

$correo_electronico = $_POST['correo_electronico'];
$contrasena = $_POST['contrasena'];

$consulta = "SELECT * FROM usuarios WHERE correo_electronico='$correo_electronico' AND contrasena='$contrasena'";
echo "Consulta ejecutada: $consulta <br>";

$validar_login = mysqli_query($conexion, $consulta);

if (!$validar_login) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

echo "Filas encontradas: " . mysqli_num_rows($validar_login) . "<br>";

if (mysqli_num_rows($validar_login) > 0) {
    $_SESSION['usuario'] = $correo_electronico;
    header("location: ../SueñoDoradosindex.php");
    exit;
} else {
    echo '
    <script>
    alert("Usuario no existe, verifique los datos introducidos");
    window.location = "../index.php";
    </script>
    ';
    exit;
}
?>