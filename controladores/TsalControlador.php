<?php
require_once __DIR__ . "/../modelos/Tsal.php";

class TsalControlador {

    public function listar() {
        $lista = Tsal::listar();
        require __DIR__ . "/../vistas/tsal/lista.php";
    }

    public function registrar() {
        $error = "";

        if (isset($_POST["nombre"])) {
            $nombre      = $_POST["nombre"];
            $descripcion = $_POST["desccripcion"];
            try {
                $sal = new Tsal($nombre, $descripcion);
                $sal->guardar();
                header("Location: index.php?modulo=tsal");
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } else {
            $nombre      = "";
            $descripcion = "";
        }

        $titulo     = "Registrar tipo de sal";
        $textoBoton = "Registrar";
        $colorBoton = "btn-success";
        require __DIR__ . "/../vistas/tsal/formulario.php";
    }

    public function editar() {
        $id    = $_GET["id"];
        $error = "";

        if (isset($_POST["nombre"])) {
            $nombre      = $_POST["nombre"];
            $descripcion = $_POST["desccripcion"];
            try {
                $sal = new Tsal($nombre, $descripcion);
                $sal->actualizar($id);
                header("Location: index.php?modulo=tsal");
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } else {
            $s = Tsal::buscarPorId($id);
            $nombre      = $s["nombre"];
            $descripcion = $s["desccripcion"];
        }

        $titulo     = "Editar tipo de sal #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-warning";
        require __DIR__ . "/../vistas/tsal/formulario.php";
    }

    public function eliminar() {
        try {
            Tsal::eliminar($_GET["id"]);
            header("Location: index.php?modulo=tsal");
        } catch (PDOException $e) {
            $msg = ($e->getCode() == "23000")
                ? "No se puede eliminar: hay presentaciones que usan este tipo de sal."
                : $e->getMessage();
            header("Location: index.php?modulo=tsal&error=" . urlencode($msg));
        }
        exit;
    }
}
