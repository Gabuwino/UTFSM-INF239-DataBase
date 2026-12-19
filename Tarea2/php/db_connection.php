<?php
$servername = "localhost";  // Servidor local
$username = "root";         // Usuario de MySQL (por defecto es root)
$password = "";             // Contraseña de MySQL (por defecto en XAMPP es vacío)
$dbname = "tarea2bd";         // Nombre de la base de datos que creaste

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
