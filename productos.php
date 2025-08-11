<?php

session_start();


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "crear") {
    $nombre = trim($_POST['name'] ?? '');
    $precio = trim($_POST['price'] ?? '');

    if ($nombre != "" && $precio != "") {
        $_SESSION["ultimo_producto"] = ["nombre" => $nombre, "precio" => $precio];
        header('Location: productosList.php');
    } else {
        $error = "Completar todos los campos";
        header("Location: productos.php?error=$error");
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

    <?php
    if ($_GET['error']) {
        echo "<p> {$_GET['error']} </p>";
    } elseif ($_GET['ok']) {
        echo "<p> {$_GET['ok']} </p>";
    }
    ?>
    <style>
        .total {
            height: 100vh;
        }
    </style>
    <div class="container-xl total d-xl-flex justify-content-center flex-column align-items-center">
        <h2>Agregar producto</h2>
        <form method="post" action="productos.php" class="p-5 bg-light border rounded">
            <input type="hidden" name="accion" value="crear">
            <div class="mb-3">
                <label for="name" class="form-label">Producto</label>
                <input type="text" id="name" class="form-control" name="name">
                <div id="emailHelp" class="form-text">El producto debe ser un string</div>
            </div>
            <div class="mb-3">
                <label for="precio" class="form-label">Precio</label>
                <input type="number" class="form-control" id="precio" name="price">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>