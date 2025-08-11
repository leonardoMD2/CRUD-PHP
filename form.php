<?php

$errores = [];
$nombre = "";
$precio = "";

//Recibir el POST

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $nombre = trim($_POST['nombre'] ?? "");
    $precio = trim($_POST['precio'] ?? "");

    echo "$nombre - $precio";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Forms en PHP</h1>
    <form method="POST">
        <input type="text" value="<?= htmlspecialchars($nombre)?>" name="nombre" >
        <input type="number" value="<?= htmlspecialchars($nombre)?>" name="precio">
        <button type="submit">Enviar</button>
    </form>
</body>
</html>