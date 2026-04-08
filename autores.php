<?php
$titulo_pagina = "Autores";
require_once 'conexion.php';
require_once 'header.php';

$pdo = getConexion();

// Consulta de autores con sus libros usando PDO
$autores = $pdo->query("
    SELECT a.id_autor, a.nombre, a.apellido, a.telefono, a.ciudad, a.estado, a.pais,
           COUNT(ta.id_titulo) AS total_libros,
           GROUP_CONCAT(t.titulo SEPARATOR '||') AS titulos
    FROM autores a
    LEFT JOIN titulo_autor ta ON a.id_autor = ta.id_autor
    LEFT JOIN titulos t ON ta.id_titulo = t.id_titulo
    GROUP BY a.id_autor
    ORDER BY a.apellido, a.nombre
")->fetchAll();

$total = count($autores);
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="container">
        <h2><i class="fas fa-user-pen me-2"></i>Directorio de Autores</h2>
        <p>Conoce a los <strong style="color:var(--dorado)"><?php echo $total; ?></strong> autores de nuestra colección</p>
    </div>
</div>

<div class="container mb-5">

    <!-- BUSCADOR -->
    <div class="row mb-4">
        <div class="col-md-5">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="busqueda" class="form-control" placeholder="Buscar por nombre, ciudad o país...">
            </div>
        </div>
        <div class="col-md-7 d-flex align-items-center justify-content-end">
            <span class="badge" style="background:var(--cafe-claro);font-size:0.9rem;padding:8px 14px;border-radius:20px;">
                <?php echo $total; ?> autores registrados
            </span>
        </div>
    </div>

    <!-- GRID DE AUTORES -->
    <div class="row g-4" id="contenedor-autores">
        <?php foreach ($autores as $autor):
            $inicial = strtoupper(substr(trim($autor['nombre']), 0, 1));
            $nombre  = trim($autor['nombre']) . ' ' . trim($autor['apellido']);
            $libros  = $autor['titulos'] ? explode('||', $autor['titulos']) : [];
            $librosCount = $autor['total_libros'];
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="autor-card item-buscable">
                <div class="d-flex align-items-center mb-3">
                    <div class="autor-avatar"><?php echo htmlspecialchars($inicial); ?></div>
                    <div>
                        <div class="autor-nombre"><?php echo htmlspecialchars($nombre); ?></div>
                        <div style="font-size:0.8rem;color:var(--cafe-claro);font-weight:600;">
                            <i class="fas fa-book me-1"></i>
                            <?php echo $librosCount; ?> libro<?php echo $librosCount != 1 ? 's' : ''; ?>
                        </div>
                    </div>
                </div>

                <div class="autor-info mb-2">
                    <div><i class="fas fa-phone"></i><?php echo htmlspecialchars($autor['telefono']); ?></div>
                    <div>
                        <i class="fas fa-map-marker-alt"></i>
                        <?php echo htmlspecialchars($autor['ciudad']); ?>, 
                        <?php echo htmlspecialchars($autor['estado']); ?> — 
                        <?php echo htmlspecialchars($autor['pais']); ?>
                    </div>
                </div>

                <?php if (!empty($libros)): ?>
                <div style="margin-top:0.8rem;border-top:1px dashed var(--crema-oscuro);padding-top:0.7rem;">
                    <small style="font-weight:700;color:var(--cafe-medio);font-size:0.78rem;">
                        <i class="fas fa-list me-1"></i>OBRAS:
                    </small>
                    <ul style="margin:4px 0 0;padding-left:1.2rem;">
                        <?php foreach ($libros as $lib): ?>
                        <li style="font-size:0.8rem;color:#555;line-height:1.6;">
                            <?php echo htmlspecialchars(substr($lib, 0, 50)) . (strlen($lib) > 50 ? '...' : ''); ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- TABLA RESUMEN -->
    <div class="mt-5">
        <h4 style="font-family:'Playfair Display',serif;color:var(--cafe-oscuro);">
            <i class="fas fa-table me-2" style="color:var(--cafe-claro)"></i>Resumen de Autores
        </h4>
        <div class="tabla-wrapper mt-3">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Apellido</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Ciudad</th>
                        <th>País</th>
                        <th class="text-center">Libros</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($autores as $a): ?>
                    <tr>
                        <td><small style="color:var(--cafe-claro);font-weight:600;"><?php echo htmlspecialchars($a['id_autor']); ?></small></td>
                        <td><?php echo htmlspecialchars(trim($a['apellido'])); ?></td>
                        <td><?php echo htmlspecialchars(trim($a['nombre'])); ?></td>
                        <td><?php echo htmlspecialchars($a['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($a['ciudad']); ?></td>
                        <td><?php echo htmlspecialchars($a['pais']); ?></td>
                        <td class="text-center">
                            <span class="badge" style="background:var(--cafe-claro);"><?php echo $a['total_libros']; ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
