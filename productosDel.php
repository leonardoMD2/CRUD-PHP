<?php
require "db.php";

$idURL = 0;
if ($_GET['id'] != 0) {
    $idURL = (int)$_GET["id"];
} else {
    header('Location: productos.php?err=bad_id');
    exit;
}
$nombreProducto = $_GET["nombre"];
echo $nombreProducto;
$stmt = $pdo->prepare("DELETE FROM producto WHERE id = :id");
$stmt->execute([":id" => $idURL]);
var_dump($_GET["nombre"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Eliminando producto</h1>
    <p>Producto <?= htmlspecialchars($nombreProducto) ?> eliminado</p>
</body>

</html>