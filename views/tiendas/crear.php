<?php
declare(strict_types=1);

$pageTitle = 'Nueva Tienda';
$currentPage = 'tiendas';

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$errorMsg = null;
$formData = [
    'id_tienda' => '',
    'nombre_tienda' => '',
    'direcc_tienda' => '',
    'ciudad' => '',
    'estado' => '',
    'pais' => 'USA',
    'cod_postal' => '',
    'terminos' => 'Net 30',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'id_tienda' => trim((string)($_POST['id_tienda'] ?? '')),
        'nombre_tienda' => trim((string)($_POST['nombre_tienda'] ?? '')),
        'direcc_tienda' => trim((string)($_POST['direcc_tienda'] ?? '')),
        'ciudad' => trim((string)($_POST['ciudad'] ?? '')),
        'estado' => strtoupper(trim((string)($_POST['estado'] ?? ''))),
        'pais' => strtoupper(trim((string)($_POST['pais'] ?? 'USA'))),
        'cod_postal' => trim((string)($_POST['cod_postal'] ?? '')),
        'terminos' => trim((string)($_POST['terminos'] ?? 'Net 30')),
    ];

    if ($formData['id_tienda'] === '' || strlen($formData['id_tienda']) > 4) {
        $errorMsg = 'El ID de la tienda es obligatorio y debe tener máximo 4 caracteres.';
    } elseif ($formData['nombre_tienda'] === '') {
        $errorMsg = 'El nombre de la tienda no puede estar vacío.';
    } elseif ($formData['ciudad'] === '' || strlen($formData['estado']) !== 2) {
        $errorMsg = 'La ciudad es obligatoria y el estado debe tener 2 letras.';
    } else {
        try {
            $db = (new Database())->getConnection();
            $tiendaModel = new Tienda($db);

            if ($tiendaModel->getById($formData['id_tienda']) !== null) {
                $errorMsg = 'Ya existe una tienda con ese ID.';
            } elseif ($tiendaModel->create($formData)) {
                header('Location: index.php');
                exit;
            } else {
                $errorMsg = 'No se pudo guardar la tienda.';
            }
        } catch (Throwable $e) {
            $errorMsg = 'Error al guardar: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Registrar Tienda</h1>
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="post" action="crear.php" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">ID Tienda (máx. 4) *</label>
                <input type="text" name="id_tienda" maxlength="4" required
                       class="form-control" value="<?= htmlspecialchars($formData['id_tienda']) ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label">Nombre de la Tienda *</label>
                <input type="text" name="nombre_tienda" maxlength="40" required
                       class="form-control" value="<?= htmlspecialchars($formData['nombre_tienda']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Términos de Pago</label>
                <select name="terminos" class="form-select">
                    <option value="Net 30" <?= $formData['terminos'] === 'Net 30' ? 'selected' : '' ?>>Net 30</option>
                    <option value="Net 60" <?= $formData['terminos'] === 'Net 60' ? 'selected' : '' ?>>Net 60</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Dirección</label>
                <input type="text" name="direcc_tienda" maxlength="40"
                       class="form-control" value="<?= htmlspecialchars($formData['direcc_tienda']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Ciudad *</label>
                <input type="text" name="ciudad" maxlength="15" required
                       class="form-control" value="<?= htmlspecialchars($formData['ciudad']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado (2 letras) *</label>
                <input type="text" name="estado" maxlength="2" required
                       class="form-control text-uppercase" value="<?= htmlspecialchars($formData['estado']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">País (3 letras)</label>
                <input type="text" name="pais" maxlength="3"
                       class="form-control text-uppercase" value="<?= htmlspecialchars($formData['pais']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Código Postal</label>
                <input type="text" name="cod_postal" maxlength="5"
                       class="form-control" value="<?= htmlspecialchars($formData['cod_postal']) ?>">
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary">Guardar Tienda</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>