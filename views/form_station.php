<div class="mb-3">
    <a href="index.php" class="text-decoration-none">&larr; Volver al listado</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 mb-4"><?= $station ? 'Editar Estación' : 'Crear Nueva Estación' ?></h1>
                <form action="index.php" method="POST">
                    <input type="hidden" name="entity" value="station">
                    <input type="hidden" name="action" value="<?= $station ? 'update' : 'create' ?>">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <?php if ($station): ?>
                        <input type="hidden" name="station_id" value="<?= htmlspecialchars($station['id']) ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="codigo" class="form-label">Código Estación</label>
                            <input type="text" class="form-control" id="codigo" name="codigo" value="<?= htmlspecialchars($station['codigo'] ?? '') ?>" required pattern="^ST.*">
                        </div>
                        <div class="col-md-6">
                            <label for="marca" class="form-label">Marca</label>
                            <input type="text" class="form-control" id="marca" name="marca" value="<?= htmlspecialchars($station['marca'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="tipo" class="form-label">Tipo</label>
                            <input type="text" class="form-control" id="tipo" name="tipo" value="<?= htmlspecialchars($station['tipo'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="ubicacion" class="form-label">Ubicación</label>
                            <input type="text" class="form-control" id="ubicacion" name="ubicacion" value="<?= htmlspecialchars($station['ubicacion'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary fw-bold px-4">Guardar Estación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>