<?php
session_start(); // Iniciar la sesión

// Verificar si se ha enviado el ID de la consola
if (isset($_POST['id_consola']) && isset($_POST['nombre_consola'])) {
    // Obtener los datos de la consola
    $id_consola = $_POST['id_consola'];
    $nombre_consola = $_POST['nombre_consola'];

    // Crear un array de carrito si no existe
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = array();
    }

    // Agregar la consola al carrito
    $_SESSION['carrito'][] = array('id_consola' => $id_consola, 'nombre_consola' => $nombre_consola);

    // Redirigir a la página de carrito (o donde quieras)
    header("Location: carrito.php");
    exit();
} else {
    echo "Error al agregar la consola al carrito.";
}
?>
