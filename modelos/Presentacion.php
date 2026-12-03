<?php
require_once __DIR__ . "/../config/Conexion.php";

class Presentacion {

    private $id_sal;
    private $nombre;
    private $envase;
    private $peso_g;
    private $precio;
    private $stock_actual;
    private $stock_minimo;

    public function __construct($id_sal, $nombre, $envase, $peso_g, $precio, $stock_actual, $stock_minimo) {
        $this->id_sal       = $id_sal;
        $this->nombre       = $nombre;
        $this->envase       = $envase;
        $this->peso_g       = $peso_g;
        $this->precio       = $precio;
        $this->stock_actual = $stock_actual;
        $this->stock_minimo = $stock_minimo;
    }

    // C
    public function guardar() {
        $pdo = Conexion::conectar();
        $sql = "INSERT INTO presentaciones (id_sal, nombre, envase, peso_g, precio, stock_actual, stock_minimo)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$this->id_sal, $this->nombre, $this->envase, $this->peso_g,
                        $this->precio, $this->stock_actual, $this->stock_minimo]);
    }

    // R — con JOIN para mostrar el NOMBRE de la sal y no solo su código
    public static function listar() {
        $pdo = Conexion::conectar();
        $sql = "SELECT p.*, t.nombre AS sal
                FROM presentaciones p
                LEFT JOIN tsal t ON p.id_sal = t.id_sal
                ORDER BY p.id_presentacion";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function buscarPorId($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("SELECT * FROM presentaciones WHERE id_presentacion = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // U
    public function actualizar($id) {
        $pdo = Conexion::conectar();
        $sql = "UPDATE presentaciones
                SET id_sal = ?, nombre = ?, envase = ?, peso_g = ?, precio = ?, stock_actual = ?, stock_minimo = ?
                WHERE id_presentacion = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$this->id_sal, $this->nombre, $this->envase, $this->peso_g,
                        $this->precio, $this->stock_actual, $this->stock_minimo, $id]);
    }

    // D (falla si tiene movimientos)
    public static function eliminar($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("DELETE FROM presentaciones WHERE id_presentacion = ?");
        $stmt->execute([$id]);
    }
}
