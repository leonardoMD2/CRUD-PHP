<?php
require "db.php";

session_start();
//--------- read ------------
function ReadData($pdo)
{
    $res = $pdo->query("SELECT* FROM producto");
    return $res->fetchAll();
}

$productoForm = $_SESSION["ultimo_producto"] ?? null;
//------------Insert------------
if (isset($productoForm)) {
    $query = $pdo->prepare("INSERT INTO producto (nombre, precio) VALUES (:nombre, :precio)");
    $query->execute([
        ":nombre" => $productoForm["nombre"],
        ":precio" => $productoForm["precio"]
    ]);

    //quita el último valor del session
    unset($_SESSION['ultimo_producto']);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
$productosDB = ReadData($pdo);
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
    <h1 class="text-center">Listado de productos</h1>
    <div class="container-xl total d-xl-flex justify-content-center  align-items-center">

        <table class="table table-striped">
            <tbody>
                <thead>
                    <tr>
                        <th scope="col">id</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Eliminar</th>
                    </tr>
                </thead>
                <?php if ($productosDB): ?>
                    <?php foreach ($productosDB as $prod): ?>
                        <tr>
                            <th scope="row"> <?= urlencode($prod["id"]) ?></th>
                            <td><?= htmlspecialchars($prod["nombre"]) ?></td>
                            <td>$<?= htmlspecialchars($prod["precio"]) ?></td>
                            <td>
                                <a href='productosDel.php?id=<?= urlencode($prod["id"]) ?>&nombre=<?= urlencode($prod['nombre']) ?>'
                                    onclick="return confirm('¿Seguro que quieres eliminar este producto?');"
                                    class="btn btn-danger btn-sm">

                                    Eliminar
                                </a>
                                |
                                <a href='productosEdit.php?id=<?= urlencode($prod["id"]) ?>
                                ' class="btn btn-success btn-sm">
                                    Editar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?= "NO hay productos en la DB"; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</body>

</html>