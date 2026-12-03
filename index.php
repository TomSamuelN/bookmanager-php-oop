<?php
declare(strict_types=1);

$pageTitle = 'Inicio';
$currentPage = 'inicio';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$errorMsg = null;
$totalTiendas = 0;
$totalTitulos = 0;
$totalPublicadores = 0;

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tituloModel = new Titulo($db);

    $totalTiendas = count($tiendaModel->getAll());
    $totalTitulos = count($tituloModel->getAll());
    $totalPublicadores = count($tituloModel->getPublicadores());
} catch (Throwable $e) {
    $errorMsg = 'No se pudo conectar con la base de datos: ' . $e->getMessage();
}

require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-4">Panel Principal</h1>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php else: ?>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Tiendas registradas</div>
                    <div class="fs-2 fw-bold"><?= $totalTiendas ?></div>
                    <a href="<?= $basePath ?>/views/tiendas/index.php" class="btn btn-sm btn-outline-primary mt-2">
                        Gestionar tiendas
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Títulos en catálogo</div>
                    <div class="fs-2 fw-bold"><?= $totalTitulos ?></div>
                    <a href="<?= $basePath ?>/views/titulos/index.php" class="btn btn-sm btn-outline-primary mt-2">
                        Gestionar títulos
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Editoriales (Publicadores)</div>
                    <div class="fs-2 fw-bold"><?= $totalPublicadores ?></div>
                    <a href="<?= $basePath ?>/views/titulos/crear.php" class="btn btn-sm btn-outline-secondary mt-2">
                        Nuevo título
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>