<?php
require_once __DIR__ . "/../modelos/Movimiento.php";
require_once __DIR__ . "/../modelos/Presentacion.php";
require_once __DIR__ . "/../modelos/Productor.php";

class MovimientoControlador {

    public function listar() {
        $lista = Movimiento::listar();
        require __DIR__ . "/../vistas/movimientos/lista.php";
    }

    public function registrar() {
        $error = "";

        if (isset($_POST["cantidad"])) {
            $id_presentacion = $_POST["id_presentacion"];
            $id_productor    = $_POST["id_productor"];
            $tipo            = $_POST["tipo"];
            $cantidad        = $_POST["cantidad"];
            $fecha           = $_POST["fecha"];
            $motivo          = $_POST["motivo"];
            try {
                $m = new Movimiento($id_presentacion, $id_productor, $tipo, $cantidad, $fecha, $motivo);
                $m->guardar();   // guarda el movimiento Y ajusta el stock
                header("Location: index.php?modulo=movimientos");
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } else {
            $id_presentacion = "";
            $id_productor    = "";
            $tipo            = "salida";
            $cantidad        = "";
            $fecha           = date("Y-m-d");
            $motivo          = "";
        }

        $presentaciones = Presentacion::listar();
        $productores    = Productor::listar();
        $titulo     = "Registrar movimiento";
        $textoBoton = "Registrar";
        $colorBoton = "btn-success";
        require __DIR__ . "/../vistas/movimientos/formulario.php";
    }

    public function editar() {
        $id    = $_GET["id"];
        $error = "";

        if (isset($_POST["cantidad"])) {
            $id_presentacion = $_POST["id_presentacion"];
            $id_productor    = $_POST["id_productor"];
            $tipo            = $_POST["tipo"];
            $cantidad        = $_POST["cantidad"];
            $fecha           = $_POST["fecha"];
            $motivo          = $_POST["motivo"];
            try {
                $m = new Movimiento($id_presentacion, $id_productor, $tipo, $cantidad, $fecha, $motivo);
                $m->actualizar($id);   // deshace el movimiento viejo y aplica el nuevo
                header("Location: index.php?modulo=movimientos");
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } else {
            $r = Movimiento::buscarPorId($id);
            $id_presentacion = $r["id_presentacion"];
            $id_productor    = $r["id_productor"];
            $tipo            = $r["tipo"];
            $cantidad        = $r["cantidad"];
            $fecha           = $r["fecha"];
            $motivo          = $r["motivo"];
        }

        $presentaciones = Presentacion::listar();
        $productores    = Productor::listar();
        $titulo     = "Editar movimiento #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-warning";
        require __DIR__ . "/../vistas/movimientos/formulario.php";
    }

    public function eliminar() {
        try {
            Movimiento::eliminar($_GET["id"]);   // borra y devuelve el stock
            header("Location: index.php?modulo=movimientos");
        } catch (Exception $e) {
            header("Location: index.php?modulo=movimientos&error=" . urlencode($e->getMessage()));
        }
        exit;
    }
}
