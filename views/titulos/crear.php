<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = strtoupper(trim($_POST['id_titulo'] ?? ''));
    $titulo = trim($_POST['titulo'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $id_pub = trim($_POST['id_pub'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $avance = $_POST['avance'] ?? '';
    $ventas = $_POST['total_ventas'] ?? '';

    if ($id === '' || strlen($id) > 6) {
        $errores[] = 'El ID del título es obligatorio y debe tener máximo 6 caracteres.';
    } elseif ($tituloModel->exists($id)) {
        $errores[] = "El ID de título '{$id}' ya existe.";
    }
    if ($titulo === '') {
        $errores[] = 'El nombre del título no puede estar vacío.';
    }
    if ($tipo === '') {
        $errores[] = 'La categoría (tipo) es obligatoria.';
    }
    if ($id_pub === '') {
        $errores[] = 'Debes seleccionar una editorial.';
    }
    if ($precio !== '' && (float)$precio < 0) {
        $errores[] = 'El precio no puede ser negativo.';
    }
    if ($avance !== '' && (float)$avance < 0) {
        $errores[] = 'El avance no puede ser negativo.';
    }
    if ($ventas !== '' && (int)$ventas < 0) {
        $errores[] = 'El total de ventas no puede ser negativo.';
    }

    if (empty($errores)) {
        if ($tituloModel->create($_POST)) {
            header('Location: index.php?msg=ok');
            exit;
        }
        $errores[] = 'Error al registrar el título.';
    }
}

$pageTitle = 'Nuevo Título - BookManager';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Registrar Nuevo Título</h1>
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
                    <label class="form-label">ID Título (máx. 6) *</label>
                    <input type="text" name="id_titulo" class="form-control text-uppercase" maxlength="6" required
                           value="<?= htmlspecialchars($_POST['id_titulo'] ?? '') ?>" placeholder="Ej. BU9999">
                </div>
                <div class="col-md-9">
                    <label class="form-label">Título del Libro *</label>
                    <input type="text" name="titulo" class="form-control" maxlength="60" required
                           value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Categoría (Tipo) *</label>
                    <select name="tipo" class="form-select" required>
                        <?php
                        $tipos = ['business', 'mod_cook', 'popular_comp', 'psychology', 'trad_cook', 'UNDECIDED'];
                        $selTipo = $_POST['tipo'] ?? 'business';
                        foreach ($tipos as $tp): ?>
                            <option value="<?= $tp ?>" <?= $selTipo === $tp ? 'selected' : '' ?>><?= $tp ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Editorial (Publicador) *</label>
                    <select name="id_pub" class="form-select" required>
                        <option value="">-- Seleccionar Editorial --</option>
                        <?php foreach ($publicadores as $pub): ?>
                            <option value="<?= htmlspecialchars($pub['id_pub']) ?>"
                                <?= ($_POST['id_pub'] ?? '') === $pub['id_pub'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pub['id_pub'] . ' - ' . $pub['nombre_pub']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha de Publicación *</label>
                    <input type="date" name="fecha_pub" class="form-control" required
                           value="<?= htmlspecialchars($_POST['fecha_pub'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Precio ($)</label>
                    <input type="number" step="0.01" min="0" name="precio" class="form-control"
                           value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>" placeholder="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Avance ($)</label>
                    <input type="number" step="0.01" min="0" name="avance" class="form-control"
                           value="<?= htmlspecialchars($_POST['avance'] ?? '') ?>" placeholder="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Total Ventas</label>
                    <input type="number" min="0" name="total_ventas" class="form-control"
                           value="<?= htmlspecialchars($_POST['total_ventas'] ?? '0') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Contrato *</label>
                    <select name="contrato" class="form-select" required>
                        <option value="1" <?= ($_POST['contrato'] ?? '1') === '1' ? 'selected' : '' ?>>Activo (1)</option>
                        <option value="0" <?= ($_POST['contrato'] ?? '') === '0' ? 'selected' : '' ?>>Pendiente (0)</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Notas / Descripción</label>
                    <textarea name="notas" class="form-control" rows="2" maxlength="255"><?= htmlspecialchars($_POST['notas'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Guardar Título</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>