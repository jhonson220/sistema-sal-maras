<?php

$activo = isset($_GET["modulo"]) ? $_GET["modulo"] : "presentaciones";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($titulo); ?> - Salmaras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">🧂 Proyecto Maras</span>
        <div>
            <a href="index.php?modulo=presentaciones" class="btn btn-sm <?php echo $activo == "presentaciones" ? "btn-light" : "btn-outline-light"; ?>">Presentaciones</a>
            <a href="index.php?modulo=tsal"           class="btn btn-sm <?php echo $activo == "tsal" ? "btn-light" : "btn-outline-light"; ?>">Tipos de sal</a>
            <a href="index.php?modulo=movimientos"    class="btn btn-sm <?php echo $activo == "movimientos" ? "btn-light" : "btn-outline-light"; ?>">Movimientos</a>
            <a href="index.php?modulo=productores"    class="btn btn-sm <?php echo $activo == "productores" ? "btn-light" : "btn-outline-light"; ?>">Productores</a>
        </div>
    </div>
</nav>

<div class="container pb-4">
    <h1 class="text-center text-white p-2 mb-4" style="background-color: Magenta;"><?php echo htmlspecialchars($titulo); ?></h1>

    <?php if (!empty($_GET["error"])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($_GET["error"]); ?></div>
    <?php endif; ?>
