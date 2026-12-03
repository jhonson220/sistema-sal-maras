<?php
require_once __DIR__ . "/../config/Conexion.php";

class Tsal {

    private $nombre;
    private $descripcion;

    public function __construct($nombre, $descripcion) {
        $this->nombre      = $nombre;
        $this->descripcion = $descripcion;
    }

    // C — Registrar un tipo de sal
    public function guardar() {
        $pdo = Conexion::conectar();
        // OJO: la columna en tu base se llama "desccripcion" (con dos c)
        $stmt = $pdo->prepare("INSERT INTO tsal (nombre, desccripcion) VALUES (?, ?)");
        $stmt->execute([$this->nombre, $this->descripcion]);
    }

    // R — Traer todos
    public static function listar() {
        $pdo = Conexion::conectar();
        $stmt = $pdo->query("SELECT * FROM tsal ORDER BY id_sal");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // R — Traer uno por id
    public static function buscarPorId($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("SELECT * FROM tsal WHERE id_sal = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // U — Actualizar
    public function actualizar($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("UPDATE tsal SET nombre = ?, desccripcion = ? WHERE id_sal = ?");
        $stmt->execute([$this->nombre, $this->descripcion, $id]);
    }

    // D — Eliminar (falla si hay presentaciones de esta sal: llave foránea)
    public static function eliminar($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("DELETE FROM tsal WHERE id_sal = ?");
        $stmt->execute([$id]);
    }
}
