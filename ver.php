<?php
include "conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver imágenes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #000; /* negro */
            color: #fff;
            text-align: center;
        }
        h1 {
            color: teal;
        }
        .btn {
            background-color: teal;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin: 20px 0;
            font-size: 16px;
        }
        .btn:hover {
            background-color: #008080cc;
        }
        .galeria {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 20px;
        }
        .galeria img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            margin: 10px;
            border: 3px solid teal;
            border-radius: 12px;
            transition: transform 0.3s;
        }
        .galeria img:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <h1>Galería de imágenes</h1>
    
    <!-- Botón para mostrar las imágenes -->
    <form method="post">
        <button type="submit" name="ver" class="btn">Ver todas las imágenes</button>
    </form>

    <?php
    if (isset($_POST['ver'])) {
        $sql = "SELECT * FROM imagenes ORDER BY id DESC";
        $resultado = $conexion->query($sql);

        if ($resultado->num_rows > 0) {
            echo "<div class='galeria'>";
            while ($fila = $resultado->fetch_assoc()) {
                echo "<img src='data:image/jpeg;base64,".base64_encode($fila['imagen'])."'/>";
            }
            echo "</div>";
        } else {
            echo "<p>No hay imágenes guardadas.</p>";
        }
    }
    ?>
</body>
</html>
