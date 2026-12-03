<?php
$titulo = "Productores";
require __DIR__ . "/../layout/cabecera.php";
?>

    <a href="index.php?modulo=productores&accion=registrar" class="btn btn-success mb-3">+ Agregar productor</a>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Sector</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lista as $p): ?>
            <tr>
                <td><?php echo $p["id_productor"]; ?></td>
                <td><?php echo htmlspecialchars($p["nombre"] ?? ""); ?></td>
                <td><?php echo htmlspecialchars($p["sector"] ?? ""); ?></td>
                <td><?php echo htmlspecialchars($p["telefono"] ?? ""); ?></td>
                <td>
                    <a href="index.php?modulo=productores&accion=editar&id=<?php echo $p["id_productor"]; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="index.php?modulo=productores&accion=eliminar&id=<?php echo $p["id_productor"]; ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Seguro que deseas eliminar este productor?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Total de productores: <b><?php echo count($lista); ?></b></p>

<?php require __DIR__ . "/../layout/pie.php"; ?>
