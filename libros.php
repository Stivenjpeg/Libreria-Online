<?php
$titulo_pagina = "Libros";
require_once 'conexion.php';
require_once 'header.php';

$pdo = getConexion();

// Filtro por tipo (GET)
$filtroTipo = isset($_GET['tipo']) ? trim($_GET['tipo']) : '';

// Mapa tipos a español
$tiposES = [
    'business'     => 'Negocios',
    'mod_cook'     => 'Cocina Moderna',
    'trad_cook'    => 'Cocina Tradicional',
    'psychology'   => 'Psicología',
    'popular_comp' => 'Computación',
    'UNDECIDED'    => 'Sin categoría',
];

// Obtener tipos disponibles
$tipos = $pdo->query("SELECT DISTINCT tipo FROM titulos ORDER BY tipo")->fetchAll(PDO::FETCH_COLUMN);

// Consulta de libros con PDO
if ($filtroTipo !== '') {
    $stmt = $pdo->prepare("
        SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.total_ventas, t.notas, t.fecha_pub,
               GROUP_CONCAT(CONCAT(a.nombre,' ',a.apellido) SEPARATOR ', ') AS autores
        FROM titulos t
        LEFT JOIN titulo_autor ta ON t.id_titulo = ta.id_titulo
        LEFT JOIN autores a ON ta.id_autor = a.id_autor
        WHERE t.tipo = :tipo
        GROUP BY t.id_titulo
        ORDER BY t.titulo
    ");
    $stmt->execute([':tipo' => $filtroTipo]);
} else {
    $stmt = $pdo->query("
        SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.total_ventas, t.notas, t.fecha_pub,
               GROUP_CONCAT(CONCAT(a.nombre,' ',a.apellido) SEPARATOR ', ') AS autores
        FROM titulos t
        LEFT JOIN titulo_autor ta ON t.id_titulo = ta.id_titulo
        LEFT JOIN autores a ON ta.id_autor = a.id_autor
        GROUP BY t.id_titulo
        ORDER BY t.titulo
    ");
}
$libros = $stmt->fetchAll();
$total  = count($libros);
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="container">
        <h2><i class="fas fa-book me-2"></i>Catálogo de Libros</h2>
        <p>Explora nuestra colección completa &mdash; <strong style="color:var(--dorado)"><?php echo $total; ?></strong> títulos disponibles</p>
    </div>
</div>

<div class="container mb-5">

    <!-- FILTROS Y BÚSQUEDA -->
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-md-5">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="busqueda" class="form-control" placeholder="Buscar por título o autor...">
            </div>
        </div>
        <div class="col-md-5">
            <form method="GET" class="d-flex gap-2">
                <select name="tipo" class="form-select" onchange="this.form.submit()">
                    <option value="">— Todos los géneros —</option>
                    <?php foreach ($tipos as $t): ?>
                    <option value="<?php echo htmlspecialchars($t); ?>" <?php echo $filtroTipo === $t ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($tiposES[$t] ?? ucfirst($t)); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($filtroTipo): ?>
                <a href="libros.php" class="btn btn-outline-secondary">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="col-md-2 text-end">
            <span class="badge" style="background:var(--cafe-claro);font-size:0.9rem;padding:8px 14px;border-radius:20px;">
                <?php echo $total; ?> resultado<?php echo $total != 1 ? 's' : ''; ?>
            </span>
        </div>
    </div>

    <!-- GRID DE LIBROS -->
    <?php if ($total === 0): ?>
    <div class="text-center py-5">
        <i class="fas fa-search fa-3x" style="color:var(--cafe-claro);opacity:0.5;"></i>
        <h4 class="mt-3" style="color:var(--cafe-medio);">No se encontraron libros</h4>
        <a href="libros.php" class="btn mt-2" style="background:var(--cafe-claro);color:#fff;border-radius:20px;">Ver todos</a>
    </div>
    <?php else: ?>
    <div class="row g-4" id="contenedor-libros">
        <?php foreach ($libros as $libro):
            $tipo   = $tiposES[$libro['tipo']] ?? ucfirst($libro['tipo']);
            $precio = $libro['precio'] ? '$' . number_format($libro['precio'], 2) : 'Sin precio';
            $fecha  = $libro['fecha_pub'] ? date('d/m/Y', strtotime($libro['fecha_pub'])) : '—';
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 item-buscable">
                <div class="card-header-libro">
                    <span class="badge-tipo"><?php echo htmlspecialchars($tipo); ?></span>
                    <h5 class="mt-2"><?php echo htmlspecialchars($libro['titulo']); ?></h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="mb-2" style="font-size:0.88rem;color:#666;">
                        <i class="fas fa-user me-1" style="color:var(--cafe-claro)"></i>
                        <strong>Autor(es):</strong> <?php echo $libro['autores'] ? htmlspecialchars($libro['autores']) : 'Desconocido'; ?>
                    </p>
                    <?php if ($libro['notas']): ?>
                    <p class="flex-grow-1" style="font-size:0.85rem;color:#555;line-height:1.5;">
                        <?php echo htmlspecialchars(substr($libro['notas'], 0, 120)) . (strlen($libro['notas']) > 120 ? '...' : ''); ?>
                    </p>
                    <?php endif; ?>
                    <hr style="border-color:var(--crema-oscuro);">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="precio-tag"><?php echo $precio; ?></span>
                        <div class="text-end">
                            <?php if ($libro['total_ventas']): ?>
                            <div class="ventas-info">
                                <i class="fas fa-chart-line me-1"></i><?php echo number_format($libro['total_ventas']); ?> ventas
                            </div>
                            <?php endif; ?>
                            <div style="font-size:0.78rem;color:#aaa;">
                                <i class="far fa-calendar me-1"></i><?php echo $fecha; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background:var(--crema);border-top:1px solid var(--crema-oscuro);">
                    <small style="color:var(--cafe-claro);font-weight:600;">
                        <i class="fas fa-barcode me-1"></i>ISBN: <?php echo htmlspecialchars($libro['id_titulo']); ?>
                    </small>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
