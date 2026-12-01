<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$pageTitle = 'Títulos (Libros) - BookManager';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Inventario de Títulos (Libros)</h1>
    <a href="crear.php" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i>Nuevo Título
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
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th>Fecha Pub.</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($titulos)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No hay títulos registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($titulos as $lib): ?>
                        <tr>
                            <td><span class="badge bg-dark"><?= htmlspecialchars($lib['id_titulo']) ?></span></td>
                            <td class="fw-semibold"><?= htmlspecialchars($lib['titulo']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($lib['tipo']) ?></span></td>
                            <td><?= htmlspecialchars($lib['nombre_pub'] ?? $lib['id_pub']) ?></td>
                            <td>
                                <?= $lib['precio'] !== null ? '$' . number_format((float)$lib['precio'], 2) : '<span class="text-muted">N/A</span>' ?>
                            </td>
                            <td><?= $lib['total_ventas'] !== null ? number_format((int)$lib['total_ventas']) : '0' ?></td>
                            <td><?= htmlspecialchars(substr($lib['fecha_pub'], 0, 10)) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="editar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="eliminar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-sm btn-danger" title="Eliminar">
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