<?php
declare(strict_types=1);

$pageTitle = 'Eliminar Título';
$currentPage = 'titulos';

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$errorMsg = null;
$id = strtoupper(trim((string)($_GET['id'] ?? $_POST['id_titulo'] ?? '')));

if ($id === '') {
    header('Location: index.php');
    exit;
}

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $libro = $tituloModel->getById($id);

    if ($libro === null) {
        header('Location: index.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_eliminar'])) {
        if ($tituloModel->delete($id)) {
            header('Location: index.php');
            exit;
        }
        $errorMsg = 'No se pudo eliminar el título.';
    }
} catch (Throwable $e) {
    $errorMsg = 'Error al eliminar el título: ' . $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Eliminar Título</h1>
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <p class="mb-3">¿Deseas eliminar definitivamente el siguiente título?</p>
        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>ID:</strong> <?= htmlspecialchars((string)$libro['id_titulo']) ?></li>
            <li class="list-group-item"><strong>Título:</strong> <?= htmlspecialchars((string)$libro['titulo']) ?></li>
            <li class="list-group-item"><strong>Tipo:</strong> <?= htmlspecialchars((string)$libro['tipo']) ?></li>
        </ul>
        <form method="post" action="eliminar.php?id=<?= urlencode($id) ?>" class="d-flex gap-2">
            <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($id) ?>">
            <button type="submit" name="confirmar_eliminar" value="1" class="btn btn-danger">
                Sí, eliminar
            </button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>