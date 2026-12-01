<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? '';
$libro = $tituloModel->getById($id);

if (!$libro) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tituloModel->delete($id)) {
        header('Location: index.php?msg=ok');
        exit;
    }
}

$pageTitle = 'Eliminar Título - BookManager';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card border-danger">
    <div class="card-header bg-danger text-white fw-bold">
        Confirmar Eliminación de Título
    </div>
    <div class="card-body">
        <p class="fs-5">¿Estás seguro de que deseas eliminar este libro del inventario?</p>
        <ul>
            <li><strong>ID:</strong> <?= htmlspecialchars($libro['id_titulo']) ?></li>
            <li><strong>Título:</strong> <?= htmlspecialchars($libro['titulo']) ?></li>
            <li><strong>Categoría:</strong> <?= htmlspecialchars($libro['tipo']) ?></li>
        </ul>
        <form method="POST" action="">
            <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Sí, Eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>