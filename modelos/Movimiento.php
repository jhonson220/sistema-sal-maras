<?php
require_once __DIR__ . "/../config/Conexion.php";

class Movimiento {

    private $id_presentacion;
    private $id_productor;
    private $tipo;      
    private $cantidad;
    private $fecha;
    private $motivo;

    public function __construct($id_presentacion, $id_productor, $tipo, $cantidad, $fecha, $motivo) {
        $this->id_presentacion = $id_presentacion;
      
        $this->id_productor    = ($id_productor === "") ? null : $id_productor;
        $this->tipo            = $tipo;
        $this->cantidad        = (int)$cantidad;
        $this->fecha           = $fecha;
        $this->motivo          = ($motivo === "") ? null : $motivo;
    }

   
   
    private static function aplicarStock($pdo, $idPresentacion, $tipo, $cantidad, $sentido) {
        if ($idPresentacion === null) {
            return; 
        }

        $stmt = $pdo->prepare("SELECT nombre, stock_actual FROM presentaciones WHERE id_presentacion = ? FOR UPDATE");
        $stmt->execute([$idPresentacion]);
        $p = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$p) {
            throw new Exception("La presentación elegida no existe.");
        }

        $cambio = ($tipo == "entrada") ? $cantidad : -$cantidad;
        $nuevo  = $p["stock_actual"] + ($cambio * $sentido);

        if ($nuevo < 0) {
            throw new Exception("Stock insuficiente en '" . $p["nombre"] . "': hay " . $p["stock_actual"]
                . " unidades y esta operación lo dejaría en " . $nuevo . ".");
        }

        $up = $pdo->prepare("UPDATE presentaciones SET stock_actual = ? WHERE id_presentacion = ?");
        $up->execute([$nuevo, $idPresentacion]);
    }

    // C — Registrar movimiento + actualizar stock (todo o nada)
    public function guardar() {
        $this->validar();
        $pdo = Conexion::conectar();
        $pdo->beginTransaction();
        try {
            self::aplicarStock($pdo, $this->id_presentacion, $this->tipo, $this->cantidad, 1);

            $sql = "INSERT INTO movimientos (id_presentacion, id_productor, tipo, cantidad, fecha, motivo)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$this->id_presentacion, $this->id_productor, $this->tipo,
                            $this->cantidad, $this->fecha, $this->motivo]);
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

  
    public static function listar() {
        $pdo = Conexion::conectar();
        $sql = "SELECT m.*, p.nombre AS presentacion, p.envase, p.peso_g, pr.nombre AS productor
                FROM movimientos m
                LEFT JOIN presentaciones p ON m.id_presentacion = p.id_presentacion
                LEFT JOIN productores pr   ON m.id_productor = pr.id_productor
                ORDER BY m.fecha DESC, m.id DESC";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function buscarPorId($id) {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("SELECT * FROM movimientos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // U — deshace el efecto del movimiento viejo y aplica el nuevo
    public function actualizar($id) {
        $this->validar();
        $pdo = Conexion::conectar();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("SELECT * FROM movimientos WHERE id = ? FOR UPDATE");
            $stmt->execute([$id]);
            $viejo = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$viejo) {
                throw new Exception("El movimiento no existe.");
            }

            self::aplicarStock($pdo, $viejo["id_presentacion"], $viejo["tipo"], (int)$viejo["cantidad"], -1);
            self::aplicarStock($pdo, $this->id_presentacion, $this->tipo, $this->cantidad, 1);

            $sql = "UPDATE movimientos
                    SET id_presentacion = ?, id_productor = ?, tipo = ?, cantidad = ?, fecha = ?, motivo = ?
                    WHERE id = ?";
            $up = $pdo->prepare($sql);
            $up->execute([$this->id_presentacion, $this->id_productor, $this->tipo,
                          $this->cantidad, $this->fecha, $this->motivo, $id]);
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    
    public static function eliminar($id) {
        $pdo = Conexion::conectar();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("SELECT * FROM movimientos WHERE id = ? FOR UPDATE");
            $stmt->execute([$id]);
            $viejo = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$viejo) {
                throw new Exception("El movimiento no existe.");
            }

            self::aplicarStock($pdo, $viejo["id_presentacion"], $viejo["tipo"], (int)$viejo["cantidad"], -1);

            $del = $pdo->prepare("DELETE FROM movimientos WHERE id = ?");
            $del->execute([$id]);
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private function validar() {
        if ($this->tipo != "entrada" && $this->tipo != "salida") {
            throw new Exception("El tipo debe ser entrada o salida.");
        }
        if ($this->cantidad <= 0) {
            throw new Exception("La cantidad debe ser mayor que 0.");
        }
    }
}
