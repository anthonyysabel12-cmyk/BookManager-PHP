<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$pageTitle = 'Tiendas - BookManager';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Gestión de Tiendas</h1>
    <a href="crear.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Nueva Tienda
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Operación realizada correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad / Estado</th>
                    <th>País / CP</th>
                    <th>Términos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tiendas)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No hay tiendas registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tiendas as $t): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($t['id_tienda']) ?></span></td>
                            <td class="fw-semibold"><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                            <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                            <td><?= htmlspecialchars($t['ciudad'] . ', ' . $t['estado']) ?></td>
                            <td><?= htmlspecialchars($t['pais'] . ' - ' . $t['cod_postal']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($t['terminos']) ?></span></td>
                            <td class="text-end">
                                <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-danger" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>