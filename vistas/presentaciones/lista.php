<?php
$titulo = "Presentaciones";
require __DIR__ . "/../layout/cabecera.php";
$bajos = 0;
?>

    <a href="index.php?modulo=presentaciones&accion=registrar" class="btn btn-success mb-3">+ Agregar presentación</a>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Tipo de sal</th>
                <th>Nombre</th>
                <th>Envase</th>
                <th>Peso (g)</th>
                <th>Precio (S/)</th>
                <th>Stock actual</th>
                <th>Stock mínimo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lista as $p): ?>
            <?php $stockBajo = ($p["stock_actual"] <= $p["stock_minimo"]); if ($stockBajo) $bajos++; ?>
            <tr>
                <td><?php echo $p["id_presentacion"]; ?></td>
                <td><?php echo htmlspecialchars($p["sal"] ?? "—"); ?></td>
                <td><?php echo htmlspecialchars($p["nombre"] ?? ""); ?></td>
                <td><?php echo htmlspecialchars(trim($p["envase"] ?? "")); ?></td>
                <td><?php echo $p["peso_g"]; ?></td>
                <td><?php echo number_format((float)$p["precio"], 2); ?></td>
                <td>
                    <?php echo $p["stock_actual"]; ?>
                    <?php if ($stockBajo): ?><span class="badge bg-danger">Stock bajo</span><?php endif; ?>
                </td>
                <td><?php echo $p["stock_minimo"]; ?></td>
                <td>
                    <a href="index.php?modulo=presentaciones&accion=editar&id=<?php echo $p["id_presentacion"]; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="index.php?modulo=presentaciones&accion=eliminar&id=<?php echo $p["id_presentacion"]; ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Seguro que deseas eliminar esta presentación?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Total de presentaciones: <b><?php echo count($lista); ?></b> |
       Con stock bajo: <b><?php echo $bajos; ?></b></p>

<?php require __DIR__ . "/../layout/pie.php"; ?>
