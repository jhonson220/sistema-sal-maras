<?php
// Punto de entrada único. Ejemplo de URL:  index.php?modulo=presentaciones&accion=editar&id=3

// modulo (lo que va en la URL) => clase del controlador (el archivo se llama igual)
$modulos = [
    "presentaciones" => "PresentacionControlador",
    "tsal"           => "TsalControlador",
    "productores"    => "ProductorControlador",
    "movimientos"    => "MovimientoControlador",
];

if (isset($_GET["modulo"]) && isset($modulos[$_GET["modulo"]])) {
    $modulo = $_GET["modulo"];
} else {
    $modulo = "presentaciones";
}

if (isset($_GET["accion"])) {
    $accion = $_GET["accion"];
} else {
    $accion = "listar";
}

$clase = $modulos[$modulo];
require_once "controladores/" . $clase . ".php";
$controlador = new $clase();

if ($accion == "registrar") {
    $controlador->registrar();
} elseif ($accion == "editar") {
    $controlador->editar();
} elseif ($accion == "eliminar") {
    $controlador->eliminar();
} else {
    $controlador->listar();
}
