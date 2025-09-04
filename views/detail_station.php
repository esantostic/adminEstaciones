<div class="mb-3">
    <a href="index.php" class="text-decoration-none">&larr; Volver al listado de estaciones</a>
</div>

<div class="card shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h1 class="card-title h3">Estación: <?= htmlspecialchars($station['codigo']) ?></h1>
        <div class="row text-muted">
            <div class="col-md-4"><strong>Marca:</strong> <?= htmlspecialchars($station['marca']) ?></div>
            <div class="col-md-4"><strong>Tipo:</strong> <?= htmlspecialchars($station['tipo']) ?></div>
            <div class="col-md-4"><strong>Ubicación:</strong> <?= htmlspecialchars($station['ubicacion']) ?></div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4">Definiciones de Trama</h2>
    <button id="open-trama-modal-btn" type="button" class="btn btn-success fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#trama-modal">
        <i class="bi bi-plus-lg"></i> Crear Nueva Trama
    </button>
</div>

<div class="card shadow-sm rounded-3">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Intervalo</th>
                    <th scope="col" class="text-center">N° de Campos</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tramas)): ?>
                    <tr><td colspan="3" class="text-center py-5 text-muted">No hay tramas definidas.</td></tr>
                <?php else: ?>
                    <?php foreach ($tramas as $trama): ?>
                        <tr class="item-row">
                            <td><span class="badge text-bg-primary"><?= htmlspecialchars($trama['intervalo']) ?></span></td>
                            <td class="text-center"><?= count($trama['definicion']) ?></td>
                            <td class="text-center">
                                <div class="d-flex gap-3 justify-content-center">
                                    <button type="button" class="btn btn-link link-primary p-0 fw-medium edit-trama-btn" data-trama='<?= htmlspecialchars(json_encode($trama), ENT_QUOTES, 'UTF-8') ?>'>Editar</button>
                                    <form action="index.php" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta trama?');" class="d-inline">
                                        <input type="hidden" name="entity" value="trama">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="trama_id" value="<?= htmlspecialchars($trama['id']) ?>">
                                        <input type="hidden" name="station_id" value="<?= htmlspecialchars($station['id']) ?>">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <button type="submit" class="btn btn-link link-danger p-0 fw-medium">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<div class="modal fade" id="trama-modal" tabindex="-1" aria-labelledby="trama-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <form id="trama-form" action="index.php" method="POST">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="trama-modal-title"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="entity" value="trama">
                    <input type="hidden" name="action" id="trama-form-action">
                    <input type="hidden" name="trama_id" id="trama-id-input">
                    <input type="hidden" name="station_id" value="<?= htmlspecialchars($station['id']) ?>">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    
                    <fieldset class="mb-4">
                        <legend class="fs-6 fw-bold border-bottom pb-2 mb-3">Configuración</legend>
                        <div class="mb-3">
                            <label for="intervalo" class="form-label">Intervalo de Transmisión</label>
                            <select class="form-select" id="intervalo" name="intervalo" required style="max-width: 250px;">
                                <option value="10 minutos">10 Minutos</option>
                                <option value="1 hora">1 Hora</option>
                                <option value="24 horas">24 Horas</option>
                            </select>
                        </div>
                    </fieldset>
                    
                    <fieldset>
                        <legend class="fs-6 fw-bold border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
                            <span>Definición de Campos</span>
                            <button type="button" id="add-trama-item-btn" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Agregar Campo</button>
                        </legend>
                        <div id="trama-items-container" class="vstack gap-3"></div>
                    </fieldset>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success fw-bold">Guardar Trama</button>
                </div>
            </form>
        </div>
    </div>
</div>

<template id="trama-item-template">
    <div class="trama-item card bg-light">
        <div class="card-body p-3">
            <div class="row g-2 align-items-end">
                <div class="col-auto">
                    <span class="order-number fw-bold fs-5 text-muted"></span>
                </div>
                <div class="col">
                    <label class="form-label small">Nombre</label>
                    <input type="text" data-name="nombre" placeholder="Nombre Campo" required class="form-control form-control-sm">
                </div>
                <div class="col">
                    <label class="form-label small">Componente</label>
                    <select data-name="componente" required class="form-select form-select-sm">
                        <option value="etiqueta">Etiqueta</option>
                        <option value="hora">Hora</option>
                        <option value="dia">Día</option>
                        <option value="mes">Mes</option>
                        <option value="anio">Año</option>
                        <option value="estado">Estado</option>
                        <option value="dato">Dato (Medición)</option>
                    </select>
                </div>
                <div class="col">
                    <label class="form-label small">Tipo Dato</label>
                    <select data-name="tipo_dato" required class="form-select form-select-sm">
                        <option value="string">Texto</option>
                        <option value="float">Decimal</option>
                        <option value="integer">Entero</option>
                    </select>
                </div>
                <div class="col">
                    <label class="form-label small">Unidad</label>
                    <input type="text" data-name="unidad" placeholder="°C, %, etc." class="form-control form-control-sm">
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-trama-item-btn"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>
    </div>
</template>