<?php
declare(strict_types=1);

$pageTitle = 'Tiendas';
$currentPage = 'tiendas';

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$errorMsg = null;
$tiendas = [];

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tiendas = $tiendaModel->getAll();
} catch (Throwable $e) {
    $errorMsg = 'Error al cargar las tiendas: ' . $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Tiendas</h1>
    <a href="crear.php" class="btn btn-primary">+ Nueva tienda</a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>C.P.</th>
                    <th>Términos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tiendas)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No hay tiendas registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tiendas as $t): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$t['id_tienda']) ?></td>
                            <td><?= htmlspecialchars((string)$t['nombre_tienda']) ?></td>
                            <td><?= htmlspecialchars((string)$t['direcc_tienda']) ?></td>
                            <td><?= htmlspecialchars((string)$t['ciudad']) ?></td>
                            <td><?= htmlspecialchars((string)$t['estado']) ?></td>
                            <td><?= htmlspecialchars((string)$t['pais']) ?></td>
                            <td><?= htmlspecialchars((string)$t['cod_postal']) ?></td>
                            <td><?= htmlspecialchars((string)$t['terminos']) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="editar.php?id=<?= urlencode((string)$t['id_tienda']) ?>"
                                   class="btn btn-sm btn-warning">Editar</a>
                                <a href="eliminar.php?id=<?= urlencode((string)$t['id_tienda']) ?>"
                                   class="btn btn-sm btn-danger">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>