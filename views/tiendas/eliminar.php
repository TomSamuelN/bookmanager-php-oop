<?php
declare(strict_types=1);

$pageTitle = 'Eliminar Tienda';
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

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_eliminar'])) {
        if ($tiendaModel->delete($id)) {
            header('Location: index.php');
            exit;
        }
        $errorMsg = 'No se pudo eliminar la tienda.';
    }
} catch (Throwable $e) {
    $errorMsg = 'Error al eliminar la tienda: ' . $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Eliminar Tienda</h1>
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <p class="mb-3">¿Deseas eliminar definitivamente la siguiente tienda?</p>
        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>ID:</strong> <?= htmlspecialchars((string)$tienda['id_tienda']) ?></li>
            <li class="list-group-item"><strong>Nombre:</strong> <?= htmlspecialchars((string)$tienda['nombre_tienda']) ?></li>
            <li class="list-group-item"><strong>Ciudad / Estado:</strong> <?= htmlspecialchars((string)$tienda['ciudad']) ?>, <?= htmlspecialchars((string)$tienda['estado']) ?></li>
        </ul>
        <form method="post" action="eliminar.php?id=<?= urlencode($id) ?>" class="d-flex gap-2">
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($id) ?>">
            <button type="submit" name="confirmar_eliminar" value="1" class="btn btn-danger">
                Sí, eliminar
            </button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>