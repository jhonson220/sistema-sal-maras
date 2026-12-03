<?php
require_once __DIR__ . "/../modelos/Presentacion.php";
require_once __DIR__ . "/../modelos/Tsal.php";

class PresentacionControlador {

    public function listar() {
        $lista = Presentacion::listar();
        require __DIR__ . "/../vistas/presentaciones/lista.php";
    }

    public function registrar() {
        $error = "";

        if (isset($_POST["nombre"])) {
            $id_sal       = $_POST["id_sal"];
            $nombre       = $_POST["nombre"];
            $envase       = $_POST["envase"];
            $peso_g       = $_POST["peso_g"];
            $precio       = $_POST["precio"];
            $stock_actual = $_POST["stock_actual"];
            $stock_minimo = $_POST["stock_minimo"];
            try {
                $p = new Presentacion($id_sal, $nombre, $envase, $peso_g, $precio, $stock_actual, $stock_minimo);
                $p->guardar();
                header("Location: index.php?modulo=presentaciones");
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } else {
            $id_sal       = "";
            $nombre       = "";
            $envase       = "";
            $peso_g       = "";
            $precio       = "";
            $stock_actual = 0;
            $stock_minimo = 10;
        }

        $sales      = Tsal::listar();   // para el <select> de tipo de sal
        $titulo     = "Registrar presentación";
        $textoBoton = "Registrar";
        $colorBoton = "btn-success";
        require __DIR__ . "/../vistas/presentaciones/formulario.php";
    }

    public function editar() {
        $id    = $_GET["id"];
        $error = "";

        if (isset($_POST["nombre"])) {
            $id_sal       = $_POST["id_sal"];
            $nombre       = $_POST["nombre"];
            $envase       = $_POST["envase"];
            $peso_g       = $_POST["peso_g"];
            $precio       = $_POST["precio"];
            $stock_actual = $_POST["stock_actual"];
            $stock_minimo = $_POST["stock_minimo"];
            try {
                $p = new Presentacion($id_sal, $nombre, $envase, $peso_g, $precio, $stock_actual, $stock_minimo);
                $p->actualizar($id);
                header("Location: index.php?modulo=presentaciones");
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } else {
            $r = Presentacion::buscarPorId($id);
            $id_sal       = $r["id_sal"];
            $nombre       = $r["nombre"];
            $envase       = $r["envase"];
            $peso_g       = $r["peso_g"];
            $precio       = $r["precio"];
            $stock_actual = $r["stock_actual"];
            $stock_minimo = $r["stock_minimo"];
        }

        $sales      = Tsal::listar();
        $titulo     = "Editar presentación #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-warning";
        require __DIR__ . "/../vistas/presentaciones/formulario.php";
    }

    public function eliminar() {
        try {
            Presentacion::eliminar($_GET["id"]);
            header("Location: index.php?modulo=presentaciones");
        } catch (PDOException $e) {
            $msg = ($e->getCode() == "23000")
                ? "No se puede eliminar: la presentación tiene movimientos registrados."
                : $e->getMessage();
            header("Location: index.php?modulo=presentaciones&error=" . urlencode($msg));
        }
        exit;
    }
}
