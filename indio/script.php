<?php
// Esto es como CONECTARSE 
$conexion = new mysqli("localhost", "root", "", "indio");

// Obtener los datos que escribiste en el formulario
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];

// Así agregas registros a la base de datos, hazlo desde html
$sql = "INSERT INTO usuarios (nombre, apellido, email)
        VALUES ('$nombre', '$apellido', '$email')";
// OPCIONAL verifica si se conecta
if ($conexion->query($sql) === TRUE) {
    echo " Usuario guardado correctamente";
} else {
    echo " Error: No se pudo guardar";
}
?>