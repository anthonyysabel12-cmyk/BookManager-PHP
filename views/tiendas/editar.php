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

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre_tienda'] ?? '');
    $direccion = trim($_POST['direcc_tienda'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    $pais = trim($_POST['pais'] ?? '');
    $cp = trim($_POST['cod_postal'] ?? '');
    $terminos = trim($_POST['terminos'] ?? '');

    if ($nombre === '') {
        $errores[] = 'El nombre de la tienda no puede estar vacío.';
    }
    if ($direccion === '' || $ciudad === '' || strlen($estado) !== 2 || strlen($pais) !== 3 || $cp === '' || $terminos === '') {
        $errores[] = 'Completa todos los campos correctamente.';
    }

    if (empty($errores)) {
        if ($tiendaModel->update($id, $_POST)) {
            header('Location: index.php?msg=ok');
            exit;
        }
        $errores[] = 'Error al actualizar la tienda.';
    }
    $tienda = array_merge($tienda, $_POST);
}

$pageTitle = 'Editar Tienda - BookManager';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Editar Tienda: <?= htmlspecialchars($tienda['id_tienda']) ?></h1>
    <a href="index.php" class="btn btn-secondary">Volver</a>
</div>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errores as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">ID Tienda</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($tienda['id_tienda']) ?>" readonly>
                </div>
                <div class="col-md-9">
                    <label class="form-label">Nombre de la Tienda *</label>
                    <input type="text" name="nombre_tienda" class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Dirección *</label>
                    <input type="text" name="direcc_tienda" class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($tienda['direcc_tienda']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ciudad *</label>
                    <input type="text" name="ciudad" class="form-control" maxlength="15" required
                           value="<?= htmlspecialchars($tienda['ciudad']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado *</label>
                    <input type="text" name="estado" class="form-control text-uppercase" maxlength="2" required
                           value="<?= htmlspecialchars($tienda['estado']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">País *</label>
                    <input type="text" name="pais" class="form-control text-uppercase" maxlength="3" required
                           value="<?= htmlspecialchars($tienda['pais']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Cód. Postal *</label>
                    <input type="text" name="cod_postal" class="form-control" maxlength="5" required
                           value="<?= htmlspecialchars($tienda['cod_postal']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Términos *</label>
                    <select name="terminos" class="form-select" required>
                        <option value="Net 30" <?= $tienda['terminos'] === 'Net 30' ? 'selected' : '' ?>>Net 30</option>
                        <option value="Net 60" <?= $tienda['terminos'] === 'Net 60' ? 'selected' : '' ?>>Net 60</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Actualizar Tienda</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>