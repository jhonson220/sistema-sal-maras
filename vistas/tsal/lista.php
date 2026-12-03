<?php
$titulo = "Tipos de sal";
require __DIR__ . "/../layout/cabecera.php";
?>

    <a href="index.php?modulo=tsal&accion=registrar" class="btn btn-success mb-3">+ Agregar tipo de sal</a>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lista as $s): ?>
            <tr>
                <td><?php echo $s["id_sal"]; ?></td>
                <td><?php echo htmlspecialchars($s["nombre"] ?? ""); ?></td>
                <td><?php echo htmlspecialchars($s["desccripcion"] ?? ""); ?></td>
                <td>
                    <a href="index.php?modulo=tsal&accion=editar&id=<?php echo $s["id_sal"]; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="index.php?modulo=tsal&accion=eliminar&id=<?php echo $s["id_sal"]; ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Seguro que deseas eliminar este tipo de sal?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Total de tipos de sal: <b><?php echo count($lista); ?></b></p>

<?php require __DIR__ . "/../layout/pie.php"; ?>
