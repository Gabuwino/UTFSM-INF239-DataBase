<?php
// Incluir la conexión a la base de datos
include('db_connection.php');

// Obtener el ID de la consola de la URL
$id_consola = $_GET['id'];

// Consulta para obtener los detalles de la consola
$query_detalles = "SELECT * FROM consolas WHERE id_consola = ?";
$stmt = $conn->prepare($query_detalles);
$stmt->bind_param("i", $id_consola);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $consola = $result->fetch_assoc();
} else {
    die("Consola no encontrada.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de Consola - USteam</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Estilos opcionales -->
    <style>
        /* Estilos CSS */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .container {
            padding: 20px;
            margin: 20px auto;
            background-color: #fff;
            max-width: 800px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        footer {
            background-color: #333;
            color: #fff;
            padding: 10px;
            text-align: center;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <header>
        <h1>Detalles de la Consola</h1>
    </header>

    <div class="container">
        <h2><?php echo $consola['nombre_consola']; ?></h2>
        <p>Marca: <?php echo $consola['marca_consola']; ?></p>
        <p>Formato: <?php echo $consola['formato_consola']; ?></p>
        <p>Número de controles: <?php echo $consola['numero_controles_consola']; ?></p>
        <p>Unidades disponibles: <?php echo $consola['unidades_disponibles_consola']; ?></p>
        
        <!-- Botón para agregar al carrito -->
        <form action="agregar_carrito.php" method="post">
            <input type="hidden" name="id_consola" value="<?php echo $consola['id_consola']; ?>">
            <input type="hidden" name="nombre_consola" value="<?php echo $consola['nombre_consola']; ?>">
            <button type="submit" class="button">Agregar al Carrito</button>
        </form>
    </div>

</body>
</html>

<?php
// Cerrar la conexión a la base de datos
$conn->close();
?>
