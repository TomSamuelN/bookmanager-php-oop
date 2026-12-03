<?php
declare(strict_types=1);

$pageTitle = 'Títulos';
$currentPage = 'titulos';

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$errorMsg = null;
$titulos = [];

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $titulos = $tituloModel->getAll();
} catch (Throwable $e) {
    $errorMsg = 'Error al cargar los títulos: ' . $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Títulos (Libros)</h1>
    <a href="crear.php" class="btn btn-primary">+ Nuevo título</a>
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
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th>Contrato</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($titulos)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No hay títulos registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($titulos as $lib): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$lib['id_titulo']) ?></td>
                            <td><?= htmlspecialchars((string)$lib['titulo']) ?></td>
                            <td><?= htmlspecialchars((string)$lib['tipo']) ?></td>
                            <td><?= htmlspecialchars((string)($lib['nombre_pub'] ?? $lib['id_pub'])) ?></td>
                            <td>
                                <?= $lib['precio'] !== null
                                    ? '$' . number_format((float)$lib['precio'], 2)
                                    : '<span class="text-muted">N/A</span>' ?>
                            </td>
                            <td>
                                <?= $lib['total_ventas'] !== null
                                    ? number_format((int)$lib['total_ventas'])
                                    : '<span class="text-muted">0</span>' ?>
                            </td>
                            <td><?= ((string)$lib['contrato'] === '1') ? 'Sí' : 'No' ?></td>
                            <td class="text-end text-nowrap">
                                <a href="editar.php?id=<?= urlencode((string)$lib['id_titulo']) ?>"
                                   class="btn btn-sm btn-warning">Editar</a>
                                <a href="eliminar.php?id=<?= urlencode((string)$lib['id_titulo']) ?>"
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