<?php
require_once __DIR__ . "/../modelos/Productor.php";

class ProductorControlador {

    public function listar() {
        $lista = Productor::listar();
        require __DIR__ . "/../vistas/productores/lista.php";
    }

    public function registrar() {
        $error = "";

        if (isset($_POST["nombre"])) {
            $nombre   = $_POST["nombre"];
            $sector   = $_POST["sector"];
            $telefono = $_POST["telefono"];
            try {
                $p = new Productor($nombre, $sector, $telefono);
                $p->guardar();
                header("Location: index.php?modulo=productores");
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } else {
            $nombre   = "";
            $sector   = "";
            $telefono = "";
        }

        $titulo     = "Registrar productor";
        $textoBoton = "Registrar";
        $colorBoton = "btn-success";
        require __DIR__ . "/../vistas/productores/formulario.php";
    }

    public function editar() {
        $id    = $_GET["id"];
        $error = "";

        if (isset($_POST["nombre"])) {
            $nombre   = $_POST["nombre"];
            $sector   = $_POST["sector"];
            $telefono = $_POST["telefono"];
            try {
                $p = new Productor($nombre, $sector, $telefono);
                $p->actualizar($id);
                header("Location: index.php?modulo=productores");
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } else {
            $r = Productor::buscarPorId($id);
            $nombre   = $r["nombre"];
            $sector   = $r["sector"];
            $telefono = $r["telefono"];
        }

        $titulo     = "Editar productor #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-warning";
        require __DIR__ . "/../vistas/productores/formulario.php";
    }

    public function eliminar() {
        try {
            Productor::eliminar($_GET["id"]);
            header("Location: index.php?modulo=productores");
        } catch (PDOException $e) {
            $msg = ($e->getCode() == "23000")
                ? "No se puede eliminar: el productor tiene movimientos registrados."
                : $e->getMessage();
            header("Location: index.php?modulo=productores&error=" . urlencode($msg));
        }
        exit;
    }
}
