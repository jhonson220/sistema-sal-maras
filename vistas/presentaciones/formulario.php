<?php require __DIR__ . "/../layout/cabecera.php"; ?>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="card card-body mx-auto" style="max-width: 520px;">

        <div class="mb-3">
            <label class="form-label">Tipo de sal</label>
            <select name="id_sal" class="form-select" required>
                <option value="">-- Elegir --</option>
                <?php foreach ($sales as $s): ?>
                    <option value="<?php echo $s["id_sal"]; ?>" <?php if ($id_sal == $s["id_sal"]) echo "selected"; ?>>
                        <?php echo htmlspecialchars($s["nombre"]); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre de la presentación</label>
            <input type="text" name="nombre" maxlength="100" class="form-control" value="<?php echo htmlspecialchars($nombre ?? ""); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo de envase</label>
            <input type="text" name="envase" maxlength="40" class="form-control" value="<?php echo htmlspecialchars($envase ?? ""); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Peso en gramos</label>
            <input type="number" name="peso_g" min="1" class="form-control" value="<?php echo htmlspecialchars($peso_g ?? ""); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio (S/)</label>
            <input type="number" name="precio" step="0.01" min="0" class="form-control" value="<?php echo htmlspecialchars($precio ?? ""); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock actual <small class="text-muted">(luego cambia solo con los movimientos)</small></label>
            <input type="number" name="stock_actual" min="0" class="form-control" value="<?php echo htmlspecialchars($stock_actual ?? ""); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock mínimo <small class="text-muted">(avisa "Stock bajo")</small></label>
            <input type="number" name="stock_minimo" min="0" class="form-control" value="<?php echo htmlspecialchars($stock_minimo ?? ""); ?>" required>
        </div>

        <button class="btn <?php echo $colorBoton; ?>"><?php echo $textoBoton; ?></button>
        <a href="index.php?modulo=presentaciones" class="btn btn-secondary mt-2">Cancelar</a>

    </form>

<?php require __DIR__ . "/../layout/pie.php"; ?>
