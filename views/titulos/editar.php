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

$publicadores = $tituloModel->getPublicadores();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $id_pub = trim($_POST['id_pub'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $avance = $_POST['avance'] ?? '';
    $ventas = $_POST['total_ventas'] ?? '';

    if ($titulo === '') {
        $errores[] = 'El nombre del título no puede estar vacío.';
    }
    if ($tipo === '' || $id_pub === '') {
        $errores[] = 'La categoría y la editorial son obligatorias.';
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
        if ($tituloModel->update($id, $_POST)) {
            header('Location: index.php?msg=ok');
            exit;
        }
        $errores[] = 'Error al actualizar el título.';
    }
    $libro = array_merge($libro, $_POST);
}

$pageTitle = 'Editar Título - BookManager';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Editar Título: <?= htmlspecialchars($libro['id_titulo']) ?></h1>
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
                    <label class="form-label">ID Título</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($libro['id_titulo']) ?>" readonly>
                </div>
                <div class="col-md-9">
                    <label class="form-label">Título del Libro *</label>
                    <input type="text" name="titulo" class="form-control" maxlength="60" required
                           value="<?= htmlspecialchars($libro['titulo']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Categoría (Tipo) *</label>
                    <select name="tipo" class="form-select" required>
                        <?php
                        $tipos = ['business', 'mod_cook', 'popular_comp', 'psychology', 'trad_cook', 'UNDECIDED'];
                        foreach ($tipos as $tp): ?>
                            <option value="<?= $tp ?>" <?= $libro['tipo'] === $tp ? 'selected' : '' ?>><?= $tp ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Editorial (Publicador) *</label>
                    <select name="id_pub" class="form-select" required>
                        <?php foreach ($publicadores as $pub): ?>
                            <option value="<?= htmlspecialchars($pub['id_pub']) ?>"
                                <?= $libro['id_pub'] === $pub['id_pub'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pub['id_pub'] . ' - ' . $pub['nombre_pub']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha de Publicación *</label>
                    <input type="date" name="fecha_pub" class="form-control" required
                           value="<?= htmlspecialchars(substr($libro['fecha_pub'], 0, 10)) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Precio ($)</label>
                    <input type="number" step="0.01" min="0" name="precio" class="form-control"
                           value="<?= htmlspecialchars((string)($libro['precio'] ?? '')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Avance ($)</label>
                    <input type="number" step="0.01" min="0" name="avance" class="form-control"
                           value="<?= htmlspecialchars((string)($libro['avance'] ?? '')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Total Ventas</label>
                    <input type="number" min="0" name="total_ventas" class="form-control"
                           value="<?= htmlspecialchars((string)($libro['total_ventas'] ?? '')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Contrato *</label>
                    <select name="contrato" class="form-select" required>
                        <option value="1" <?= $libro['contrato'] === '1' ? 'selected' : '' ?>>Activo (1)</option>
                        <option value="0" <?= $libro['contrato'] === '0' ? 'selected' : '' ?>>Pendiente (0)</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Notas / Descripción</label>
                    <textarea name="notas" class="form-control" rows="2" maxlength="255"><?= htmlspecialchars($libro['notas']) ?></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Actualizar Título</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>