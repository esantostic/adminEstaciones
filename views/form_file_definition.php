<?php
// Obtenemos la fecha y hora actual en el formato requerido para el ejemplo
$current_timestamp = date('YmdHis'); 
?>
<div class="mb-3">
    <a href="index.php" class="text-decoration-none">&larr; Volver al listado</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">

                <div class="alert alert-secondary mb-4">
                    <h5 class="alert-heading small">Estructura del Nombre de Archivo:</h5>
                    <ol class="list-unstyled mb-0 small ps-3">
                        <li><span class="fw-bold">Parte 1 (Automático):</span> Nombre de la estación</li>
                        <li><span class="fw-bold">Parte 2 (Configurable):</span> Nombre de memoria del datalogger</li>
                        <li><span class="fw-bold">Parte 3 (Automático):</span> Tiempo (generado por el datalogger)</li>
                        <li><span class="fw-bold">Parte 4 (Configurable):</span> Extensión del archivo</li>
                    </ol>
                    <hr>
                    <p class="mb-0 small">
                        <strong>Ejemplo final:</strong> 
                        <code>
                           <span class="fw-bold"><?= htmlspecialchars($station['codigo']) ?></span><span class="text-primary fw-bold">_<?= htmlspecialchars($file_definition['name'] ?? 'NOMBRE') ?></span><span class="text-muted">_<?= $current_timestamp ?></span><text-success class="fw-bold"><?= htmlspecialchars($file_definition['extension'] ?? '.ext') ?></text-success>
                        </code>
                    </p>
                </div>
                
                <p class="fs-5 fw-bold mb-4">1) Nombre de la estación: <span class="text-dark"><?= htmlspecialchars($station['codigo']) ?></span></p>
                
                <form action="index.php" method="POST">
                    <input type="hidden" name="entity" value="file_definition">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="station_id" value="<?= htmlspecialchars($station['id']) ?>">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="file_name" class="form-label fs-5 fw-bold">2) Nombre de memoria del datalogger</label>
                            <input type="text" class="form-control mt-2" id="file_name" name="file_name" value="<?= htmlspecialchars($file_definition['name'] ?? 'FILE6') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="file_extension" class="form-label fs-5 fw-bold">4) Extensión del Archivo</label>
                            <input type="text" class="form-control mt-2" id="file_extension" name="file_extension" value="<?= htmlspecialchars($file_definition['extension'] ?? '.dat') ?>" required>
                             <div class="form-text mt-2">Ejemplo: .dat, .txt, .csv (debe incluir el punto)</div>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary fw-bold px-4">Guardar Definición</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>