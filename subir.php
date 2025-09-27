<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["imagen"])) {
    $imagen = $_FILES["imagen"]["tmp_name"];
    $imgContenido = addslashes(file_get_contents($imagen));

    $sql = "INSERT INTO imagenes (imagen) VALUES ('$imgContenido')";

    if ($conexion->query($sql) === TRUE) {
        echo "<h2 style='color: teal; text-align:center;'>✅ Imagen subida y guardada en la base de datos</h2>";
        echo "<div style='text-align:center;'><img src='data:image/jpeg;base64,".base64_encode(file_get_contents($_FILES["imagen"]["tmp_name"]))."' width='300'></div>";
    } else {
        echo "Error: " . $conexion->error;
    }
}
?>
