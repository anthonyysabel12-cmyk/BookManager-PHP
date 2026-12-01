<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id_tienda'] ?? '');
    $nombre = trim($_POST['nombre_tienda'] ?? '');
    $direccion = trim($_POST['direcc_tienda'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    $pais = trim($_POST['pais'] ?? '');
    $cp = trim($_POST['cod_postal'] ?? '');
    $terminos = trim($_POST['terminos'] ?? '');

    if ($id === '' || strlen($id) > 4) {
        $errores[] = 'El ID de tienda es obligatorio y debe tener máximo 4 caracteres.';
    } elseif ($tiendaModel->exists($id)) {
        $errores[] = "El ID de tienda '{$id}' ya existe.";
    }
    if ($nombre === '') {
        $errores[] = 'El nombre de la tienda no puede estar vacío.';
    }
    if ($direccion === '' || $ciudad === '' || strlen($estado) !== 2 || strlen($pais) !== 3 || $cp === '' || $terminos === '') {
        $errores[] = 'Completa todos los campos respetando el formato (Estado: 2 letras, País: 3 letras).';
    }

    if (empty($errores)) {
        if ($tiendaModel->create($_POST)) {
            header('Location: index.php?msg=ok');
            exit;
        }
        $errores[] = 'Ocurrió un error al guardar la tienda.';
    }
}

$pageTitle = 'Nueva Tienda - BookManager';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Registrar Nueva Tienda</h1>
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
                    <label class="form-label">ID Tienda (máx. 4) *</label>
                    <input type="text" name="id_tienda" class="form-control" maxlength="4" required
                           value="<?= htmlspecialchars($_POST['id_tienda'] ?? '') ?>" placeholder="Ej. 9001">
                </div>
                <div class="col-md-9">
                    <label class="form-label">Nombre de la Tienda *</label>
                    <input type="text" name="nombre_tienda" class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($_POST['nombre_tienda'] ?? '') ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Dirección *</label>
                    <input type="text" name="direcc_tienda" class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($_POST['direcc_tienda'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ciudad *</label>
                    <input type="text" name="ciudad" class="form-control" maxlength="15" required
                           value="<?= htmlspecialchars($_POST['ciudad'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado (2) *</label>
                    <input type="text" name="estado" class="form-control text-uppercase" maxlength="2" required
                           value="<?= htmlspecialchars($_POST['estado'] ?? '') ?>" placeholder="CA">
                </div>
                <div class="col-md-2">
                    <label class="form-label">País (3) *</label>
                    <input type="text" name="pais" class="form-control text-uppercase" maxlength="3" required
                           value="<?= htmlspecialchars($_POST['pais'] ?? 'USA') ?>" placeholder="USA">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Cód. Postal *</label>
                    <input type="text" name="cod_postal" class="form-control" maxlength="5" required
                           value="<?= htmlspecialchars($_POST['cod_postal'] ?? '') ?>" placeholder="90210">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Términos *</label>
                    <select name="terminos" class="form-select" required>
                        <option value="Net 30" <?= ($_POST['terminos'] ?? '') === 'Net 30' ? 'selected' : '' ?>>Net 30</option>
                        <option value="Net 60" <?= ($_POST['terminos'] ?? '') === 'Net 60' ? 'selected' : '' ?>>Net 60</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar Tienda</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>