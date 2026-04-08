<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo_pagina) ? $titulo_pagina . ' | ' : ''; ?>Librería Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --cafe-oscuro:    #3E1F00;
            --cafe-medio:     #7B3F00;
            --cafe-claro:     #C68642;
            --crema:          #FDF6EC;
            --crema-oscuro:   #F0E0C0;
            --dorado:         #D4A843;
            --texto-oscuro:   #2C1A0E;
            --verde-oliva:    #5C6B2E;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--crema);
            color: var(--texto-oscuro);
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, var(--cafe-oscuro) 0%, var(--cafe-medio) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            padding: 0.8rem 1rem;
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--dorado) !important;
            letter-spacing: 1px;
        }
        .navbar-brand i { margin-right: 8px; }
        .nav-link {
            color: var(--crema-oscuro) !important;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: color 0.3s;
            padding: 0.5rem 1rem !important;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--dorado) !important;
        }
        .navbar-toggler { border-color: var(--dorado); }
        .navbar-toggler-icon { filter: invert(1); }

        /* HERO BANNER */
        .hero-banner {
            background: linear-gradient(rgba(62,31,0,0.75), rgba(62,31,0,0.85)),
                        url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1400&q=80') center/cover no-repeat;
            padding: 80px 0 60px;
            text-align: center;
            color: var(--crema);
        }
        .hero-banner h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--dorado);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .hero-banner p { font-size: 1.15rem; color: var(--crema-oscuro); }

        /* PAGE HEADER (páginas internas) */
        .page-header {
            background: linear-gradient(135deg, var(--cafe-oscuro), var(--cafe-medio));
            color: var(--crema);
            padding: 40px 0 30px;
            margin-bottom: 2rem;
        }
        .page-header h2 {
            font-family: 'Playfair Display', serif;
            color: var(--dorado);
            font-size: 2.2rem;
        }
        .page-header p { color: var(--crema-oscuro); margin: 0; }

        /* CARDS */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(62,31,0,0.12);
            transition: transform 0.25s, box-shadow 0.25s;
            background: #fff;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 28px rgba(62,31,0,0.2);
        }
        .card-header-libro {
            background: linear-gradient(135deg, var(--cafe-medio), var(--cafe-claro));
            color: #fff;
            padding: 1rem 1.2rem;
        }
        .card-header-libro h5 {
            font-family: 'Playfair Display', serif;
            margin: 0;
            font-size: 1rem;
            line-height: 1.4;
        }
        .badge-tipo {
            background-color: var(--dorado);
            color: var(--cafe-oscuro);
            font-weight: 700;
            font-size: 0.72rem;
            padding: 3px 8px;
            border-radius: 20px;
        }
        .precio-tag {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--cafe-medio);
        }
        .ventas-info { color: #888; font-size: 0.85rem; }
        .libro-icon {
            font-size: 2.5rem;
            color: var(--cafe-claro);
            margin-bottom: 0.5rem;
        }

        /* AUTOR CARD */
        .autor-card {
            border-left: 4px solid var(--cafe-claro);
            border-radius: 10px;
            padding: 1.2rem 1.5rem;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }
        .autor-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(62,31,0,0.15);
        }
        .autor-avatar {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--cafe-medio), var(--cafe-claro));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.4rem; font-weight: 700;
            margin-right: 1rem; flex-shrink: 0;
        }
        .autor-nombre {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--cafe-oscuro);
        }
        .autor-info { font-size: 0.85rem; color: #777; }
        .autor-info i { color: var(--cafe-claro); margin-right: 4px; width: 14px; }

        /* STATS BAR */
        .stats-bar {
            background: linear-gradient(135deg, var(--cafe-oscuro), var(--cafe-medio));
            color: var(--crema);
            padding: 20px 0;
            margin-bottom: 2rem;
        }
        .stat-item { text-align: center; }
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dorado);
            font-family: 'Playfair Display', serif;
        }
        .stat-label { font-size: 0.85rem; color: var(--crema-oscuro); }

        /* FORMULARIO */
        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 4px 20px rgba(62,31,0,0.12);
        }
        .form-label { font-weight: 600; color: var(--cafe-medio); }
        .form-control, .form-select {
            border: 1.5px solid var(--crema-oscuro);
            border-radius: 8px;
            padding: 0.6rem 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--cafe-claro);
            box-shadow: 0 0 0 3px rgba(198,134,66,0.2);
        }
        .btn-enviar {
            background: linear-gradient(135deg, var(--cafe-medio), var(--cafe-claro));
            color: #fff;
            border: none;
            padding: 0.75rem 2.5rem;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        .btn-enviar:hover {
            background: linear-gradient(135deg, var(--cafe-oscuro), var(--cafe-medio));
            color: var(--dorado);
            transform: scale(1.03);
        }

        /* BUSCADOR */
        .search-wrapper { position: relative; }
        .search-wrapper input {
            padding-left: 2.8rem;
            border-radius: 30px;
            border: 2px solid var(--crema-oscuro);
        }
        .search-wrapper .fa-search {
            position: absolute; left: 1rem; top: 50%;
            transform: translateY(-50%);
            color: var(--cafe-claro);
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, var(--cafe-oscuro), #1a0a00);
            color: var(--crema-oscuro);
            padding: 2.5rem 0 1.5rem;
            margin-top: 4rem;
        }
        footer h5 {
            font-family: 'Playfair Display', serif;
            color: var(--dorado);
        }
        footer a { color: var(--crema-oscuro); text-decoration: none; }
        footer a:hover { color: var(--dorado); }
        .footer-divider {
            border-color: rgba(255,255,255,0.15);
            margin: 1.5rem 0 1rem;
        }
        .footer-copy { font-size: 0.85rem; color: rgba(255,255,255,0.45); }

        /* ALERTAS */
        .alert-exito {
            background: #e8f5e9; border-left: 4px solid #2e7d32;
            color: #1b5e20; border-radius: 8px;
        }
        .alert-error {
            background: #fce4ec; border-left: 4px solid #c62828;
            color: #7f0000; border-radius: 8px;
        }

        /* TABLA */
        .tabla-wrapper { border-radius: 12px; overflow: hidden; box-shadow: 0 3px 15px rgba(0,0,0,0.08); }
        .table thead {
            background: linear-gradient(135deg, var(--cafe-oscuro), var(--cafe-medio));
            color: var(--dorado);
        }
        .table tbody tr:hover { background-color: var(--crema); }

        /* PAGINACIÓN */
        .page-item.active .page-link {
            background-color: var(--cafe-medio);
            border-color: var(--cafe-medio);
        }
        .page-link { color: var(--cafe-medio); }
        .page-link:hover { color: var(--cafe-oscuro); }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-book-open"></i> Librería Online
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">
                        <i class="fas fa-home me-1"></i>Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'libros.php') ? 'active' : ''; ?>" href="libros.php">
                        <i class="fas fa-book me-1"></i>Libros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'autores.php') ? 'active' : ''; ?>" href="autores.php">
                        <i class="fas fa-user-pen me-1"></i>Autores
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contacto.php') ? 'active' : ''; ?>" href="contacto.php">
                        <i class="fas fa-envelope me-1"></i>Contacto
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
