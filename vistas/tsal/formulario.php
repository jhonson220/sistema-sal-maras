<?php require __DIR__ . "/../layout/cabecera.php"; ?>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="card card-body mx-auto" style="max-width: 520px;">

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" maxlength="40" class="form-control" value="<?php echo htmlspecialchars($nombre ?? ""); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <input type="text" name="desccripcion" maxlength="100" class="form-control" value="<?php echo htmlspecialchars($descripcion ?? ""); ?>">
        </div>

        <button class="btn <?php echo $colorBoton; ?>"><?php echo $textoBoton; ?></button>
        <a href="index.php?modulo=tsal" class="btn btn-secondary mt-2">Cancelar</a>

    </form>

<?php require __DIR__ . "/../layout/pie.php"; ?>
