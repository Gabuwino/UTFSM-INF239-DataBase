<?php
session_start(); // Iniciar la sesión
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - USteam</title>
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
    </style>
</head>
<body>
    <header>
        <h1>Carrito</h1>
    </header>

    <div class="container">
        <h2>Artículos en el Carrito</h2>
        <ul>
            <?php
            // Verificar si hay artículos en el carrito
            if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0) {
                foreach ($_SESSION['carrito'] as $item) {
                    echo "<li>" . $item['nombre_consola'] . "</li>";
                }
            } else {
                echo "<li>No hay artículos en el carrito.</li>";
            }
            ?>
        </ul>
    </div>

</body>
</html>
