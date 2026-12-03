<?php require __DIR__ . "/../layout/cabecera.php"; ?>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="card card-body mx-auto" style="max-width: 520px;">

        <div class="mb-3">
            <label class="form-label">Nombre del productor</label>
            <input type="text" name="nombre" maxlength="40" class="form-control" value="<?php echo htmlspecialchars($nombre ?? ""); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sector</label>
            <input type="text" name="sector" maxlength="50" class="form-control" value="<?php echo htmlspecialchars($sector ?? ""); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" maxlength="15" class="form-control" value="<?php echo htmlspecialchars($telefono ?? ""); ?>">
        </div>

        <button class="btn <?php echo $colorBoton; ?>"><?php echo $textoBoton; ?></button>
        <a href="index.php?modulo=productores" class="btn btn-secondary mt-2">Cancelar</a>

    </form>

<?php require __DIR__ . "/../layout/pie.php"; ?>
