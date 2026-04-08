<?php
$titulo_pagina = "Inicio";
require_once 'conexion.php';
require_once 'header.php';

$pdo = getConexion();

// Conteos para stats
$totalLibros  = $pdo->query("SELECT COUNT(*) FROM titulos")->fetchColumn();
$totalAutores = $pdo->query("SELECT COUNT(*) FROM autores")->fetchColumn();
$totalGeneros = $pdo->query("SELECT COUNT(DISTINCT tipo) FROM titulos")->fetchColumn();

// Últimos 6 libros
$librosRecientes = $pdo->query("
    SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.total_ventas,
           GROUP_CONCAT(CONCAT(a.nombre,' ',a.apellido) SEPARATOR ', ') AS autores
    FROM titulos t
    LEFT JOIN titulo_autor ta ON t.id_titulo = ta.id_titulo
    LEFT JOIN autores a ON ta.id_autor = a.id_autor
    GROUP BY t.id_titulo
    ORDER BY t.fecha_pub DESC
    LIMIT 6
")->fetchAll();

// Mapa de tipos a español
$tiposES = [
    'business'     => 'Negocios',
    'mod_cook'     => 'Cocina Moderna',
    'trad_cook'    => 'Cocina Tradicional',
    'psychology'   => 'Psicología',
    'popular_comp' => 'Computación',
    'UNDECIDED'    => 'Sin categoría',
];
?>

<!-- HERO -->
<section class="hero-banner">
    <div class="container">
        <h1><i class="fas fa-book-open me-2"></i>Librería Online</h1>
        <p class="mt-3">Descubre nuestra colección de libros y conoce a nuestros talentosos autores</p>
        <div class="mt-4">
            <a href="libros.php" class="btn btn-warning btn-lg me-2 fw-bold">
                <i class="fas fa-book me-1"></i> Ver Libros
            </a>
            <a href="autores.php" class="btn btn-outline-light btn-lg">
                <i class="fas fa-user-pen me-1"></i> Ver Autores
            </a>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-bar">
    <div class="container">
        <div class="row text-center">
            <div class="col-4 stat-item">
                <div class="stat-number"><?php echo $totalLibros; ?></div>
                <div class="stat-label"><i class="fas fa-book me-1"></i>Libros</div>
            </div>
            <div class="col-4 stat-item">
                <div class="stat-number"><?php echo $totalAutores; ?></div>
                <div class="stat-label"><i class="fas fa-user-pen me-1"></i>Autores</div>
            </div>
            <div class="col-4 stat-item">
                <div class="stat-number"><?php echo $totalGeneros; ?></div>
                <div class="stat-label"><i class="fas fa-tags me-1"></i>Géneros</div>
            </div>
        </div>
    </div>
</section>

<!-- LIBROS RECIENTES -->
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 style="font-family:'Playfair Display',serif; color:var(--cafe-oscuro);">
                <i class="fas fa-star me-2" style="color:var(--dorado)"></i>Publicaciones Recientes
            </h3>
            <p class="text-muted mb-0">Los últimos títulos añadidos a nuestra colección</p>
        </div>
        <a href="libros.php" class="btn btn-sm" style="background:var(--cafe-claro);color:#fff;border-radius:20px;">
            Ver todos <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        <?php foreach ($librosRecientes as $libro): 
            $tipo = $tiposES[$libro['tipo']] ?? ucfirst($libro['tipo']);
            $precio = $libro['precio'] ? '$' . number_format($libro['precio'], 2) : 'Sin precio';
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 item-buscable">
                <div class="card-header-libro">
                    <span class="badge-tipo"><?php echo htmlspecialchars($tipo); ?></span>
                    <h5 class="mt-2"><?php echo htmlspecialchars($libro['titulo']); ?></h5>
                </div>
                <div class="card-body">
                    <p class="mb-1" style="font-size:0.9rem;color:#777;">
                        <i class="fas fa-user me-1" style="color:var(--cafe-claro)"></i>
                        <?php echo $libro['autores'] ? htmlspecialchars($libro['autores']) : 'Autor desconocido'; ?>
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="precio-tag"><?php echo $precio; ?></span>
                        <?php if ($libro['total_ventas']): ?>
                        <span class="ventas-info">
                            <i class="fas fa-chart-line me-1"></i><?php echo number_format($libro['total_ventas']); ?> ventas
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- SECCIÓN CONTACTO CTA -->
<div style="background:var(--crema-oscuro); padding:50px 0; margin-top:2rem;">
    <div class="container text-center">
        <h3 style="font-family:'Playfair Display',serif; color:var(--cafe-oscuro);">
            ¿Tienes alguna pregunta?
        </h3>
        <p class="text-muted">Estamos aquí para ayudarte. Contáctanos y te responderemos a la brevedad.</p>
        <a href="contacto.php" class="btn btn-lg" style="background:var(--cafe-medio);color:#fff;border-radius:30px;padding:0.75rem 2.5rem;font-weight:700;">
            <i class="fas fa-envelope me-2"></i>Escríbenos
        </a>
    </div>
</div>

<?php require_once 'footer.php'; ?>
