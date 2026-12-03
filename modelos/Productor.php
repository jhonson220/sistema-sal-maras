<?php
require_once __DIR__ . "/../config/Conexion.php";

class Productor {

    private $nombre;
    private $sector;
    private $telefono;

    public function __construct($nombre, $sector, $telefono) {
        $this->nombre   = $nombre;
        $this->sector   = $sector;
        $this->telefono = $telefono;
    }

    // C
    public function guardar() {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO productores (nombre, sector, telefono) VALUES (?, ?, ?)");
        $stmt->execute([$this->nombre, $this->sector, $this->telefono]);
    }

    // R
    public static function listar() {
        $pdo = Conexion::conectar();
        $stmt = $pdo->query("SELECT * FROM productores ORDER BY id_productor");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function buscarPorId($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("SELECT * FROM productores WHERE id_productor = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // U
    public function actualizar($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("UPDATE productores SET nombre = ?, sector = ?, telefono = ? WHERE id_productor = ?");
        $stmt->execute([$this->nombre, $this->sector, $this->telefono, $id]);
    }

    // D (falla si el productor tiene movimientos)
    public static function eliminar($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("DELETE FROM productores WHERE id_productor = ?");
        $stmt->execute([$id]);
    }
}
