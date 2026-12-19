<?php
// Incluir la conexión a la base de datos
include('php/db_connection.php');

// Consulta para obtener las consolas y videojuegos con más unidades disponibles
$query_consolas = "SELECT nombre_consola, marca_consola, unidades_disponibles_consola FROM consolas ORDER BY unidades_disponibles_consola DESC LIMIT 3";
$query_videojuegos = "SELECT nombre_videojuego, clasificacion_videojuego, unidades_disponibles_videojuego FROM videojuegos ORDER BY unidades_disponibles_videojuego DESC LIMIT 3";

// Ejecutar consulta y verificar si es válida
$result_consolas = $conn->query($query_consolas);
if (!$result_consolas) {
    die("Error en la consulta de consolas: " . $conn->error);
}

$result_videojuegos = $conn->query($query_videojuegos);
if (!$result_videojuegos) {
    die("Error en la consulta de videojuegos: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>USteam - Tienda de Videojuegos</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Estilos opcionales -->
    <style>
        /* Estilos CSS */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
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
        <h1>Bienvenido a USteam</h1>
        <p>La mejor tienda de videojuegos y consolas en línea</p>
    </header>

    <nav>
        
        <a href="php/consolas.php">Consolas</a>
        <a href="php/videojuegos.php">Videojuegos</a>
        <a href="php/carrito.php">Carrito</a>
    </nav>

    <div class="container">
        <h2>Sobre nosotros</h2>
        <p>USteam es una tienda dedicada a la venta de videojuegos y consolas de las mejores marcas. Encuentra aquí las consolas más populares y videojuegos de todas las clasificaciones.</p>
        <h2>Ofertas del día</h2>
        <p>¡No te pierdas nuestras ofertas diarias con descuentos especiales en productos seleccionados!</p>
        
        <h2>Consolas con más unidades disponibles</h2>
        <ul>
            <?php
            // Mostrar las consolas con más unidades disponibles
            if ($result_consolas->num_rows > 0) {
                while($row = $result_consolas->fetch_assoc()) {
                    echo "<li>" . $row['nombre_consola'] . " - Marca: " . $row['marca_consola'] . " - Unidades disponibles: " . $row['unidades_disponibles_consola'] . "</li>";
                }
            } else {
                echo "<li>No hay consolas disponibles</li>";
            }
            ?>
        </ul>

        <h2>Videojuegos con más unidades disponibles</h2>
        <ul>
            <?php
            // Mostrar los videojuegos con más unidades disponibles
            if ($result_videojuegos->num_rows > 0) {
                while($row = $result_videojuegos->fetch_assoc()) {
                    echo "<li>" . $row['nombre_videojuego'] . " - Clasificación: " . $row['clasificacion_videojuego'] . " - Unidades disponibles: " . $row['unidades_disponibles_videojuego'] . "</li>";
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
