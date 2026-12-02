<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tiendaModel->delete($id)) {
        header('Location: index.php?msg=ok');
        exit;
    }
}

$pageTitle = 'Eliminar Tienda - BookManager';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card border-danger">
    <div class="card-header bg-danger text-white fw-bold">
        Confirmar Eliminación de Tienda
    </div>
    <div class="card-body">
        <p class="fs-5">¿Estás seguro de que deseas eliminar la siguiente tienda?</p>
        <ul>
            <li><strong>ID:</strong> <?= htmlspecialchars($tienda['id_tienda']) ?></li>
            <li><strong>Nombre:</strong> <?= htmlspecialchars($tienda['nombre_tienda']) ?></li>
            <li><strong>Ciudad:</strong> <?= htmlspecialchars($tienda['ciudad'] . ', ' . $tienda['estado']) ?></li>
        </ul>
        <form method="POST" action="">
            <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Sí, Eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>