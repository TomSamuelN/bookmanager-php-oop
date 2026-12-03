<?php
declare(strict_types=1);

$pageTitle = 'Nuevo Título';
$currentPage = 'titulos';

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$errorMsg = null;
$publicadores = [];
$formData = [
    'id_titulo' => '',
    'titulo' => '',
    'tipo' => 'business',
    'id_pub' => '',
    'precio' => '',
    'avance' => '',
    'total_ventas' => '',
    'notas' => '',
    'fecha_pub' => date('Y-m-d\TH:i'),
    'contrato' => '1',
];

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $publicadores = $tituloModel->getPublicadores();
    if (!empty($publicadores) && $formData['id_pub'] === '') {
        $formData['id_pub'] = (string)$publicadores[0]['id_pub'];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formData = [
            'id_titulo' => strtoupper(trim((string)($_POST['id_titulo'] ?? ''))),
            'titulo' => trim((string)($_POST['titulo'] ?? '')),
            'tipo' => trim((string)($_POST['tipo'] ?? 'business')),
            'id_pub' => trim((string)($_POST['id_pub'] ?? '')),
            'precio' => trim((string)($_POST['precio'] ?? '')),
            'avance' => trim((string)($_POST['avance'] ?? '')),
            'total_ventas' => trim((string)($_POST['total_ventas'] ?? '')),
            'notas' => trim((string)($_POST['notas'] ?? '')),
            'fecha_pub' => trim((string)($_POST['fecha_pub'] ?? '')),
            'contrato' => ((string)($_POST['contrato'] ?? '1') === '0') ? '0' : '1',
        ];

        $precioVal = ($formData['precio'] === '') ? null : (float)$formData['precio'];
        $avanceVal = ($formData['avance'] === '') ? null : (float)$formData['avance'];
        $ventasVal = ($formData['total_ventas'] === '') ? null : (int)$formData['total_ventas'];

        if ($formData['id_titulo'] === '' || strlen($formData['id_titulo']) > 6) {
            $errorMsg = 'El ID del título es obligatorio y debe tener máximo 6 caracteres.';
        } elseif ($formData['titulo'] === '') {
            $errorMsg = 'El título del libro no puede estar vacío.';
        } elseif ($formData['tipo'] === '') {
            $errorMsg = 'El tipo de libro es obligatorio.';
        } elseif ($formData['id_pub'] === '') {
            $errorMsg = 'Debes seleccionar una editorial.';
        } elseif ($precioVal !== null && $precioVal < 0) {
            $errorMsg = 'El precio no puede ser negativo.';
        } elseif ($avanceVal !== null && $avanceVal < 0) {
            $errorMsg = 'El avance no puede ser negativo.';
        } elseif ($ventasVal !== null && $ventasVal < 0) {
            $errorMsg = 'El total de ventas no puede ser negativo.';
        } elseif ($tituloModel->getById($formData['id_titulo']) !== null) {
            $errorMsg = 'Ya existe un título con ese ID.';
        } elseif ($tituloModel->create($formData)) {
            header('Location: index.php');
            exit;
        } else {
            $errorMsg = 'No se pudo guardar el título.';
        }
    }
} catch (Throwable $e) {
    $errorMsg = 'Error al procesar el título: ' . $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Registrar Título</h1>
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="post" action="crear.php" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">ID Título (máx. 6) *</label>
                <input type="text" name="id_titulo" maxlength="6" required
                       class="form-control text-uppercase" value="<?= htmlspecialchars($formData['id_titulo']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Título *</label>
                <input type="text" name="titulo" maxlength="60" required
                       class="form-control" value="<?= htmlspecialchars($formData['titulo']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo *</label>
                <input type="text" name="tipo" maxlength="15" required
                       class="form-control" value="<?= htmlspecialchars($formData['tipo']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Editorial (Publicador) *</label>
                <select name="id_pub" class="form-select" required>
                    <option value="">-- Selecciona una editorial --</option>
                    <?php foreach ($publicadores as $pub): ?>
                        <option value="<?= htmlspecialchars((string)$pub['id_pub']) ?>"
                            <?= $formData['id_pub'] === (string)$pub['id_pub'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string)$pub['nombre_pub']) ?> (<?= htmlspecialchars((string)$pub['id_pub']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Precio</label>
                <input type="number" step="0.01" min="0" name="precio"
                       class="form-control" value="<?= htmlspecialchars($formData['precio']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Avance</label>
                <input type="number" step="0.01" min="0" name="avance"
                       class="form-control" value="<?= htmlspecialchars($formData['avance']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Total Ventas</label>
                <input type="number" step="1" min="0" name="total_ventas"
                       class="form-control" value="<?= htmlspecialchars($formData['total_ventas']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Contrato</label>
                <select name="contrato" class="form-select">
                    <option value="1" <?= $formData['contrato'] === '1' ? 'selected' : '' ?>>Sí (1)</option>
                    <option value="0" <?= $formData['contrato'] === '0' ? 'selected' : '' ?>>No (0)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha de Publicación</label>
                <input type="datetime-local" name="fecha_pub"
                       class="form-control" value="<?= htmlspecialchars($formData['fecha_pub']) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Notas</label>
                <input type="text" name="notas" maxlength="255"
                       class="form-control" value="<?= htmlspecialchars($formData['notas']) ?>">
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary">Guardar Título</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>