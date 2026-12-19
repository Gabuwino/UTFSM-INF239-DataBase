<?php
// Incluir la conexión a la base de datos
include('db_connection.php');

// Consulta para obtener todos los videojuegos ordenados por calificación
$query_videojuegos = "SELECT nombre_videojuego, clasificacion_videojuego, calificacion_videojuego, unidades_disponibles_videojuego FROM videojuegos ORDER BY calificacion_videojuego DESC";

// Ejecutar consulta y verificar si es válida
$result_videojuegos = $conn->query($query_videojuegos);
if (!$result_videojuegos) {
    die("Error en la consulta de videojuegos: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Videojuegos Disponibles - USteam</title>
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

        nav {
            background-color: #444;
            overflow: hidden;
        }

        nav a {
            float: left;
            display: block;
            color: #fff;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

        nav a:hover {
            background-color: #555;
            color: white;
        }

        .container {
            padding: 20px;
            margin: 20px auto;
            background-color: #fff;
            max-width: 800px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            background-color: #f9f9f9;
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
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
    </style>
</head>
<body>
    <header>
        <h1>Videojuegos Disponibles</h1>
    </header>

    <nav>
        <a href="../index.php">Página Principal</a>
        <a href="consolas.php">Consolas</a>
        <a href="carrito.php">Carrito</a>
    </nav>

    <div class="container">
        <h2>Lista de videojuegos</h2>
        <ul>
            <?php
            // Mostrar todos los videojuegos ordenados por calificación
            if ($result_videojuegos->num_rows > 0) {
                while($row = $result_videojuegos->fetch_assoc()) {
                    echo "<li>" . $row['nombre_videojuego'] . " - Clasificación: " . $row['clasificacion_videojuego'] . " - Calificación: " . $row['calificacion_videojuego'] . " - Unidades disponibles: " . $row['unidades_disponibles_videojuego'] . "</li>";
                }
            } else {
                echo "<li>No hay videojuegos disponibles</li>";
            }
            ?>
        </ul>
    </div>

</body>
</html>

<?php
// Cerrar la conexión a la base de datos
$conn->close();
?>
