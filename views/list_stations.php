<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Gestor de Estaciones</h1>
    <a href="?view=create_station" class="btn btn-primary fw-bold shadow-sm">
        <i class="bi bi-plus-lg"></i> Crear Estación
    </a>
</div>

<div class="card shadow-sm rounded-3">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Marca</th>
                    <th scope="col">Ubicación</th>
                    <th scope="col">Acciones</th>
                    <th scope="col">Estructura</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stations)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No hay estaciones creadas.</td></tr>
                <?php else: ?>
                    <?php foreach ($stations as $estacion): ?>
                        <tr class="item-row">
                            <td class="fw-medium"><?= htmlspecialchars($estacion['codigo']) ?></td>
                            <td><?= htmlspecialchars($estacion['marca']) ?></td>
                            <td><?= htmlspecialchars($estacion['ubicacion']) ?></td>
                            <td>
                                <div class="d-flex gap-3">
                                    <a href="?view=edit_station&id=<?= htmlspecialchars($estacion['id']) ?>" class="link-primary text-decoration-none" title="Editar Estación">
                                        <i class="bi bi-pencil-square fs-5"></i>
                                    </a>
                                    <form action="index.php" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar esta estación y todas sus configuraciones asociadas?');" class="d-inline">
                                        <input type="hidden" name="entity" value="station">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="station_id" value="<?= htmlspecialchars($estacion['id']) ?>">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <button type="submit" class="btn btn-link link-danger p-0" title="Eliminar Estación">
                                            <i class="bi bi-trash3 fs-5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td>
                                <div class="vstack gap-1 align-items-baseline">
                                    <a href="?view=define_file&id=<?= htmlspecialchars($estacion['id']) ?>" class="link-success fw-medium">Nombre de Archivo</a>
                                    <a href="?view=station&id=<?= htmlspecialchars($estacion['id']) ?>" class="link-success fw-medium">Orden de Trama</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>