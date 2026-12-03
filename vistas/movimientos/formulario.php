<?php require __DIR__ . "/../layout/cabecera.php"; ?>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="card card-body mx-auto" style="max-width: 520px;">

        <div class="mb-3">
            <label class="form-label">Presentación</label>
            <select name="id_presentacion" class="form-select" required>
                <option value="">-- Elegir --</option>
                <?php foreach ($presentaciones as $p): ?>
                    <option value="<?php echo $p["id_presentacion"]; ?>" <?php if ($id_presentacion == $p["id_presentacion"]) echo "selected"; ?>>
                        <?php echo htmlspecialchars($p["nombre"] . " - " . trim($p["envase"]) . " " . $p["peso_g"] . " g (stock: " . $p["stock_actual"] . ")"); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Productor <small class="text-muted">(opcional)</small></label>
            <select name="id_productor" class="form-select">
                <option value="">-- Ninguno --</option>
                <?php foreach ($productores as $pr): ?>
                    <option value="<?php echo $pr["id_productor"]; ?>" <?php if ($id_productor == $pr["id_productor"]) echo "selected"; ?>>
                        <?php echo htmlspecialchars($pr["nombre"]); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo de movimiento</label>
            <select name="tipo" class="form-select" required>
                <option value="entrada" <?php if ($tipo == "entrada") echo "selected"; ?>>Entrada (suma al stock)</option>
                <option value="salida" <?php if ($tipo == "salida") echo "selected"; ?>>Salida (resta del stock)</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Cantidad</label>
            <input type="number" name="cantidad" min="1" class="form-control" value="<?php echo htmlspecialchars($cantidad ?? ""); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control" value="<?php echo htmlspecialchars($fecha ?? ""); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Motivo <small class="text-muted">(opcional)</small></label>
            <input type="text" name="motivo" maxlength="120" class="form-control" value="<?php echo htmlspecialchars($motivo ?? ""); ?>">
        </div>

        <button class="btn <?php echo $colorBoton; ?>"><?php echo $textoBoton; ?></button>
        <a href="index.php?modulo=movimientos" class="btn btn-secondary mt-2">Cancelar</a>

    </form>

<?php require __DIR__ . "/../layout/pie.php"; ?>
