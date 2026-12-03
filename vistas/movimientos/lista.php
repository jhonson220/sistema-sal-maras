<?php
$titulo = "Movimientos";
require __DIR__ . "/../layout/cabecera.php";
?>

    <a href="index.php?modulo=movimientos&accion=registrar" class="btn btn-success mb-3">+ Registrar movimiento</a>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Presentación</th>
                <th>Productor</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Fecha</th>
                <th>Motivo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lista as $m): ?>
            <tr>
                <td><?php echo $m["id"]; ?></td>
                <td>
                    <?php echo htmlspecialchars($m["presentacion"] ?? "—"); ?>
                    <small class="text-muted"><?php echo htmlspecialchars(trim($m["envase"] ?? "")); ?> <?php echo $m["peso_g"]; ?> g</small>
                </td>
                <td><?php echo htmlspecialchars($m["productor"] ?? "—"); ?></td>
                <td>
                    <span class="badge <?php echo $m["tipo"] == "entrada" ? "bg-success" : "bg-warning text-dark"; ?>">
                        <?php echo htmlspecialchars($m["tipo"] ?? ""); ?>
                    </span>
                </td>
                <td><?php echo $m["cantidad"]; ?></td>
                <td><?php echo $m["fecha"]; ?></td>
                <td><?php echo htmlspecialchars($m["motivo"] ?? ""); ?></td>
                <td>
                    <a href="index.php?modulo=movimientos&accion=editar&id=<?php echo $m["id"]; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="index.php?modulo=movimientos&accion=eliminar&id=<?php echo $m["id"]; ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Eliminar este movimiento? El stock se corregirá automáticamente.')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Total de movimientos: <b><?php echo count($lista); ?></b></p>

<?php require __DIR__ . "/../layout/pie.php"; ?>
