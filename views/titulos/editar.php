<?php
declare(strict_types=1);

$pageTitle = 'Editar Título';
$currentPage = 'titulos';

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$errorMsg = null;
$publicadores = [];
$id = strtoupper(trim((string)($_GET['id'] ?? $_POST['id_titulo'] ?? '')));

if ($id === '') {
    header('Location: index.php');
    exit;
}

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $publicadores = $tituloModel->getPublicadores();
    $libro = $tituloModel->getById($id);

    if ($libro === null) {
        header('Location: index.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $datos = [
            'id_titulo' => $id,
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

        $libro = array_merge($libro, $datos);

        $precioVal = ($datos['precio'] === '') ? null : (float)$datos['precio'];
        $avanceVal = ($datos['avance'] === '') ? null : (float)$datos['avance'];
        $ventasVal = ($datos['total_ventas'] === '') ? null : (int)$datos['total_ventas'];

        if ($datos['titulo'] === '') {
            $errorMsg = 'El título del libro no puede estar vacío.';
        } elseif ($datos['tipo'] === '') {
            $errorMsg = 'El tipo de libro es obligatorio.';
        } elseif ($datos['id_pub'] === '') {
            $errorMsg = 'Debes seleccionar una editorial.';
        } elseif ($precioVal !== null && $precioVal < 0) {
            $errorMsg = 'El precio no puede ser negativo.';
        } elseif ($avanceVal !== null && $avanceVal < 0) {
            $errorMsg = 'El avance no puede ser negativo.';
        } elseif ($ventasVal !== null && $ventasVal < 0) {
            $errorMsg = 'El total de ventas no puede ser negativo.';
        } elseif ($tituloModel->update($id, $datos)) {
            header('Location: index.php');
            exit;
        } else {
            $errorMsg = 'No se pudo actualizar el título.';
        }
    }

    $tsFecha = strtotime((string)($libro['fecha_pub'] ?? 'now'));
    $fechaInput = $tsFecha ? date('Y-m-d\TH:i', $tsFecha) : date('Y-m-d\TH:i');
} catch (Throwable $e) {
    $errorMsg = 'Error al procesar el título: ' . $e->getMessage();
    $fechaInput = date('Y-m-d\TH:i');
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Editar Título #<?= htmlspecialchars($id) ?></h1>
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="post" action="editar.php?id=<?= urlencode($id) ?>" class="row g-3">
            <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($id) ?>">
            <div class="col-md-3">
                <label class="form-label">ID Título</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($id) ?>" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Título *</label>
                <input type="text" name="titulo" maxlength="60" required
                       class="form-control" value="<?= htmlspecialchars((string)$libro['titulo']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo *</label>
                <input type="text" name="tipo" maxlength="15" required
                       class="form-control" value="<?= htmlspecialchars((string)$libro['tipo']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Editorial (Publicador) *</label>
                <select name="id_pub" class="form-select" required>
                    <option value="">-- Selecciona una editorial --</option>
                    <?php foreach ($publicadores as $pub): ?>
                        <option value="<?= htmlspecialchars((string)$pub['id_pub']) ?>"
                            <?= ((string)$libro['id_pub'] === (string)$pub['id_pub']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string)$pub['nombre_pub']) ?> (<?= htmlspecialchars((string)$pub['id_pub']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Precio</label>
                <input type="number" step="0.01" min="0" name="precio"
                       class="form-control" value="<?= htmlspecialchars((string)($libro['precio'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Avance</label>
                <input type="number" step="0.01" min="0" name="avance"
                       class="form-control" value="<?= htmlspecialchars((string)($libro['avance'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Total Ventas</label>
                <input type="number" step="1" min="0" name="total_ventas"
                       class="form-control" value="<?= htmlspecialchars((string)($libro['total_ventas'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Contrato</label>
                <select name="contrato" class="form-select">
                    <option value="1" <?= ((string)$libro['contrato'] === '1') ? 'selected' : '' ?>>Sí (1)</option>
                    <option value="0" <?= ((string)$libro['contrato'] === '0') ? 'selected' : '' ?>>No (0)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha de Publicación</label>
                <input type="datetime-local" name="fecha_pub"
                       class="form-control" value="<?= htmlspecialchars($fechaInput) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Notas</label>
                <input type="text" name="notas" maxlength="255"
                       class="form-control" value="<?= htmlspecialchars((string)$libro['notas']) ?>">
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-warning">Actualizar Título</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>