<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas = $tiendaModel->countAll();
$totalTitulos = $tituloModel->countAll();

$pageTitle = 'Inicio - BookManager';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Panel de Control</h1>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-start border-primary border-4 h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs fw-bold text-primary text-uppercase mb-1">Red de Distribución (Tiendas)</div>
                    <div class="h2 mb-0 fw-bold text-dark"><?= $totalTiendas ?></div>
                    <a href="views/tiendas/index.php" class="btn btn-sm btn-outline-primary mt-3">
                        Gestionar Tiendas <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <i class="bi bi-shop fs-1 text-primary opacity-25"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-start border-success border-4 h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs fw-bold text-success text-uppercase mb-1">Inventario de Libros (Títulos)</div>
                    <div class="h2 mb-0 fw-bold text-dark"><?= $totalTitulos ?></div>
                    <a href="views/titulos/index.php" class="btn btn-sm btn-outline-success mt-3">
                        Gestionar Títulos <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <i class="bi bi-journal-bookmark fs-1 text-success opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-bold">Bienvenido a BookManager</h5>
        <p class="card-text text-muted mb-0">
            Utiliza el menú lateral para administrar el catálogo de libros (<code>titulos</code>) vinculados a sus editoriales (<code>publicadores</code>) y las sucursales de distribución (<code>tiendas</code>).
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>