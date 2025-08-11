<?php
require "db.php";

$idURL = 0;
if ($_GET['id'] != 0) {
    $idURL = (int)$_GET["id"];
} else {
    header('Location: productos.php?err=bad_id');
    exit;
}

$resId = $pdo->prepare("SELECT * FROM producto WHERE id = :id");
$resId->execute([":id" => $idURL]);
$productoSeleccionado = $resId->fetch();

if (!$productoSeleccionado) {
    header('Location: productos.php?error=id_no_encontrada');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["accion"] === "actualizar") {
    $nombreUpdate = trim($_POST["name"] ?? "");
    $precioUpdate = trim($_POST["price"] ?? "");
    $precioRaw = str_replace(',', '.', $precioUpdate);

    if ($nombreUpdate != "" && $precioRaw != "" && is_numeric($precioRaw)) {
        $precio = (float)$precioRaw;
        if ($precio > 0) {
            $query = $pdo->prepare("UPDATE producto SET nombre=:n, precio=:p WHERE id=:id");
            $query->execute([
                ":n" => $nombreUpdate,
                ":p" => (float)$precio,
                ":id" => $idURL
            ]);
            header('Location: productos.php?ok=actualizado');
        } else {
            echo "Ingrese un precio válido";
        }
    } else {
        echo "Faltan datos, revisar";
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>
    <?php
    include __DIR__ . '/partials/header.php';
    ?>

    </form>
    <div class="container-xl total d-xl-flex justify-content-center flex-column align-items-center">
        <h1>Edición de productos</h1>
        <form method="post" action="productos.php" class="p-5 bg-light border rounded">
            <input type="hidden" name="accion" value="actualizar">
            <div class="mb-3">
                <label for="name" class="form-label">Producto</label>
                <input type="text" id="name" class="form-control" name="name"
                    value="<?= htmlspecialchars((string)$productoSeleccionado['nombre']) ?>">
                <div id="emailHelp" class="form-text">El producto debe ser un string</div>
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Precio</label>
                <input type="text" id="name" class="form-control" name="name"
                    value="<?= htmlspecialchars((string)$productoSeleccionado['precio']) ?>">
                <div id="emailHelp" class="form-text">El producto debe ser un string</div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <button class="btn btn-primary">
                <a href="productos.php">
                </a>
                Cancelar
            </button>

        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>