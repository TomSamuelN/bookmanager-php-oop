<?php
declare(strict_types=1);

$pageTitle = 'Editar Tienda';
$currentPage = 'tiendas';

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$errorMsg = null;
$id = trim((string)($_GET['id'] ?? $_POST['id_tienda'] ?? ''));

if ($id === '') {
    header('Location: index.php');
    exit;
}

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tienda = $tiendaModel->getById($id);

    if ($tienda === null) {
        header('Location: index.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $datos = [
            'id_tienda' => $id,
            'nombre_tienda' => trim((string)($_POST['nombre_tienda'] ?? '')),
            'direcc_tienda' => trim((string)($_POST['direcc_tienda'] ?? '')),
            'ciudad' => trim((string)($_POST['ciudad'] ?? '')),
            'estado' => strtoupper(trim((string)($_POST['estado'] ?? ''))),
            'pais' => strtoupper(trim((string)($_POST['pais'] ?? 'USA'))),
            'cod_postal' => trim((string)($_POST['cod_postal'] ?? '')),
            'terminos' => trim((string)($_POST['terminos'] ?? 'Net 30')),
        ];

        $tienda = array_merge($tienda, $datos);

        if ($datos['nombre_tienda'] === '') {
            $errorMsg = 'El nombre de la tienda no puede estar vacío.';
        } elseif ($datos['ciudad'] === '' || strlen($datos['estado']) !== 2) {
            $errorMsg = 'La ciudad es obligatoria y el estado debe tener 2 letras.';
        } elseif ($tiendaModel->update($id, $datos)) {
            header('Location: index.php');
            exit;
        } else {
            $errorMsg = 'No se pudo actualizar la tienda.';
        }
    }
} catch (Throwable $e) {
    $errorMsg = 'Error al procesar la tienda: ' . $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Editar Tienda #<?= htmlspecialchars($id) ?></h1>
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="post" action="editar.php?id=<?= urlencode($id) ?>" class="row g-3">
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($id) ?>">
            <div class="col-md-3">
                <label class="form-label">ID Tienda</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($id) ?>" disabled>
            </div>
            <div class="col-md-5">
                <label class="form-label">Nombre de la Tienda *</label>
                <input type="text" name="nombre_tienda" maxlength="40" required
                       class="form-control" value="<?= htmlspecialchars((string)$tienda['nombre_tienda']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Términos de Pago</label>
                <select name="terminos" class="form-select">
                    <option value="Net 30" <?= ($tienda['terminos'] ?? '') === 'Net 30' ? 'selected' : '' ?>>Net 30</option>
                    <option value="Net 60" <?= ($tienda['terminos'] ?? '') === 'Net 60' ? 'selected' : '' ?>>Net 60</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Dirección</label>
                <input type="text" name="direcc_tienda" maxlength="40"
                       class="form-control" value="<?= htmlspecialchars((string)$tienda['direcc_tienda']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Ciudad *</label>
                <input type="text" name="ciudad" maxlength="15" required
                       class="form-control" value="<?= htmlspecialchars((string)$tienda['ciudad']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado (2 letras) *</label>
                <input type="text" name="estado" maxlength="2" required
                       class="form-control text-uppercase" value="<?= htmlspecialchars((string)$tienda['estado']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">País (3 letras)</label>
                <input type="text" name="pais" maxlength="3"
                       class="form-control text-uppercase" value="<?= htmlspecialchars((string)$tienda['pais']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Código Postal</label>
                <input type="text" name="cod_postal" maxlength="5"
                       class="form-control" value="<?= htmlspecialchars((string)$tienda['cod_postal']) ?>">
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-warning">Actualizar Tienda</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>