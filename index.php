<?php
// index.php
$host = "localhost";
$usuario = "root";
$clave = "";
$base_datos = "dbDase";
$conexion = new mysqli($host, $usuario, $clave, $base_datos);

// Subir imagen
if (isset($_POST['subir'])) {
    $nombre = $_FILES['imagen']['name'];
    $imagen = $_FILES['imagen']['tmp_name'];
    $carpeta = "uploads/";
    if (!file_exists($carpeta)) {
        mkdir($carpeta, 0777, true);
    }
    $ruta = $carpeta . uniqid() . "_" . $nombre;
    if (move_uploaded_file($imagen, $ruta)) {
        $conexion->query("INSERT INTO imagenes (nombre, ruta) VALUES ('$nombre','$ruta')");
    }
}

// Eliminar imagen
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $res = $conexion->query("SELECT ruta FROM imagenes WHERE id=$id");
    $img = $res->fetch_assoc();
    if ($img) {
        unlink($img['ruta']);
        $conexion->query("DELETE FROM imagenes WHERE id=$id");
    }
    header("Location: index.php");
    exit;
}

// Descargar con nombre
if (isset($_GET['descargar'])) {
    $id = $_GET['descargar'];
    $res = $conexion->query("SELECT * FROM imagenes WHERE id=$id");
    $img = $res->fetch_assoc();
    if ($img) {
        $nombreDescarga = isset($_POST['nombre_descarga']) && $_POST['nombre_descarga'] != "" 
            ? $_POST['nombre_descarga'] . ".jpg" 
            : $img['nombre'];
        header("Content-Disposition: attachment; filename=" . $nombreDescarga);
        header("Content-Type: application/octet-stream");
        readfile($img['ruta']);
        exit;
    }
}

$imagenes = $conexion->query("SELECT * FROM imagenes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Galería Vampírica 🦇</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #0a0a0a, #1a1a1a);
      color: #fff;
      font-family: 'Cinzel', serif;
      text-align: center;
    }
    h1 {
      color: #ff0000;
      text-shadow: 0 0 15px #ff0000;
    }
    .card {
      background: #111;
      border: 1px solid #ff0000;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 0 25px #ff0000;
    }
    .btn-vamp {
      background: #ff0000;
      border: none;
      color: #fff;
      transition: 0.3s;
    }
    .btn-vamp:hover {
      background: #b30000;
      transform: scale(1.1);
    }
    .file-input {
      background: #222;
      color: #fff;
      border: 2px dashed #ff0000;
      padding: 15px;
      cursor: pointer;
      border-radius: 10px;
      transition: 0.3s;
    }
    .file-input:hover {
      background: #333;
      border-color: #b30000;
    }
    .modal-content {
      background: #1a1a1a;
      color: #fff;
      border: 1px solid #ff0000;
    }

    .footer-marquee {
  position: fixed;
  bottom: 0;
  width: 100%;
  background: #000;
  border-top: 2px solid #ff0000;
  overflow: hidden;
  z-index: 9999;
  box-shadow: 0 -4px 15px rgba(255,0,0,0.6);
}

.marquee-content {
  display: flex;
  gap: 100px;
  animation: scroll-left 15s linear infinite;
  white-space: nowrap;
}

.marquee-content span {
  font-family: "Cinzel Decorative", serif;
  font-size: 1.5rem;
  color: #fff;
  text-shadow: 0 0 8px #ff0000, 0 0 20px #990000, 0 0 40px #ff0000;
  letter-spacing: 2px;
}

@keyframes scroll-left {
  0%   { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}


    
  </style>
</head>
<body>
  <div class="container py-4">
    <h1 class="mb-4">📸 Galería de Vampiros 🦇</h1>

    <!-- Subir imagen -->
    <form method="POST" enctype="multipart/form-data" class="mb-4">
      <label class="file-input w-100">
        <input type="file" name="imagen" hidden onchange="previewImage(event)">
        Selecciona una imagen 🖤
      </label>
      <div id="preview" class="my-3"></div>
      <button type="submit" name="subir" class="btn btn-vamp">Subir Imagen</button>
    </form>

    <!-- Galería -->
    <div class="row g-4">
      <?php while ($img = $imagenes->fetch_assoc()): ?>
        <div class="col-md-3">
          <div class="card p-2">
            <img src="<?= $img['ruta'] ?>" class="img-fluid rounded" onclick="mostrarImagen('<?= $img['id'] ?>','<?= $img['ruta'] ?>')">
            <div class="mt-2">
              <a href="?eliminar=<?= $img['id'] ?>" class="btn btn-danger btn-sm">🗑 Eliminar</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="imagenModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center">
        <div class="modal-body">
          <img id="modalImagen" class="img-fluid rounded">
          <form method="POST" id="descargarForm" class="mt-3">
            <input type="text" name="nombre_descarga" class="form-control mb-2" placeholder="Nombre para descargar">
            <button type="submit" class="btn btn-vamp">⬇ Descargar</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function previewImage(event) {
      const reader = new FileReader();
      reader.onload = function(){
        document.getElementById('preview').innerHTML = `<img src="${reader.result}" class="img-fluid rounded" style="max-height:200px">`;
      }
      reader.readAsDataURL(event.target.files[0]);
    }

    function mostrarImagen(id, ruta) {
      document.getElementById('modalImagen').src = ruta;
      document.getElementById('descargarForm').action = "?descargar=" + id;
      new bootstrap.Modal(document.getElementById('imagenModal')).show();
    }
  </script>

  <!-- Footer estilo pasarela -->
<!-- Footer animado tipo pasarela -->
<div class="footer-marquee">
  <div class="marquee-content">
    <span>✨ Desarrollado por Héctor Plasencia ✨</span>
    <span>✨ Desarrollado por Héctor Plasencia ✨</span>
    <span>✨ Desarrollado por Héctor Plasencia ✨</span>
  </div>
</div>


</body>
</html>
