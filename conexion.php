<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tienda";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}


$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];


$sql = "SELECT * FROM user WHERE nombre = '$usuario' AND password = '$contrasena'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // El usuario ha iniciado sesión correctamente, puedes redirigirlo a otra página
    header("Location: index.html");
    exit();
} else {
    // Las credenciales son incorrectas, puedes mostrar un mensaje de error
    echo "Usuario o contraseña incorrectos.";
}

// Cerrar la conexión
$conn->close();
?>