<?php
$titulo_pagina = "Contacto";
require_once 'conexion.php';

$pdo = getConexion();

// Crear tabla contacto si no existe
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `contacto` (
        `id`         INT AUTO_INCREMENT PRIMARY KEY,
        `fecha`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `nombre`     VARCHAR(100) NOT NULL,
        `correo`     VARCHAR(150) NOT NULL,
        `asunto`     VARCHAR(150) NOT NULL,
        `comentario` TEXT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$mensaje   = '';
$tipoMsg   = '';
$formData  = ['nombre'=>'','correo'=>'','asunto'=>'','comentario'=>''];

// Procesar formulario POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre     = trim($_POST['nombre']     ?? '');
    $correo     = trim($_POST['correo']     ?? '');
    $asunto     = trim($_POST['asunto']     ?? '');
    $comentario = trim($_POST['comentario'] ?? '');

    $formData = compact('nombre','correo','asunto','comentario');

    // Validaciones
    $errores = [];
    if (empty($nombre))          $errores[] = 'El nombre es obligatorio.';
    if (empty($correo))          $errores[] = 'El correo es obligatorio.';
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo no tiene un formato válido.';
    if (empty($asunto))          $errores[] = 'El asunto es obligatorio.';
    if (empty($comentario))      $errores[] = 'El comentario es obligatorio.';
    if (strlen($comentario) < 10) $errores[] = 'El comentario debe tener al menos 10 caracteres.';

    if (empty($errores)) {
        // Insertar con PDO
        $stmt = $pdo->prepare("
            INSERT INTO contacto (nombre, correo, asunto, comentario)
            VALUES (:nombre, :correo, :asunto, :comentario)
        ");
        $stmt->execute([
            ':nombre'     => $nombre,
            ':correo'     => $correo,
            ':asunto'     => $asunto,
            ':comentario' => $comentario,
        ]);
        $mensaje  = '✅ ¡Gracias, ' . htmlspecialchars($nombre) . '! Tu mensaje fue enviado correctamente.';
        $tipoMsg  = 'exito';
        $formData = ['nombre'=>'','correo'=>'','asunto'=>'','comentario'=>''];
    } else {
        $mensaje = '⚠️ ' . implode(' ', $errores);
        $tipoMsg = 'error';
    }
}

require_once 'header.php';
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="container">
        <h2><i class="fas fa-envelope me-2"></i>Formulario de Contacto</h2>
        <p>Completa el formulario y te responderemos a la brevedad posible</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">

        <!-- COLUMNA INFO -->
        <div class="col-md-4 mb-4">
            <div style="background:#fff;border-radius:16px;padding:2rem;box-shadow:0 4px 20px rgba(62,31,0,0.1);height:100%;">
                <h5 style="font-family:'Playfair Display',serif;color:var(--cafe-oscuro);">
                    <i class="fas fa-info-circle me-2" style="color:var(--dorado)"></i>Información
                </h5>
                <hr style="border-color:var(--crema-oscuro);">

                <div class="d-flex mb-3">
                    <div style="width:44px;height:44px;background:var(--cafe-claro);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="ms-3">
                        <div style="font-weight:700;color:var(--cafe-medio);font-size:0.9rem;">Correo</div>
                        <div style="font-size:0.88rem;color:#666;">info@libreria.com</div>
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <div style="width:44px;height:44px;background:var(--cafe-claro);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="ms-3">
                        <div style="font-weight:700;color:var(--cafe-medio);font-size:0.9rem;">Teléfono</div>
                        <div style="font-size:0.88rem;color:#666;">+1 (809) 000-0000</div>
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <div style="width:44px;height:44px;background:var(--cafe-claro);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="ms-3">
                        <div style="font-weight:700;color:var(--cafe-medio);font-size:0.9rem;">Dirección</div>
                        <div style="font-size:0.88rem;color:#666;">Santo Domingo, RD</div>
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <div style="width:44px;height:44px;background:var(--cafe-claro);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="ms-3">
                        <div style="font-weight:700;color:var(--cafe-medio);font-size:0.9rem;">Horario</div>
                        <div style="font-size:0.88rem;color:#666;">Lun–Vie 8:00am – 6:00pm</div>
                    </div>
                </div>

                <div style="background:var(--crema);border-radius:10px;padding:1rem;margin-top:1.5rem;">
                    <p style="font-size:0.82rem;color:#888;margin:0;line-height:1.6;">
                        <i class="fas fa-shield-alt me-1" style="color:var(--cafe-claro)"></i>
                        Tu información es confidencial y no será compartida con terceros.
                    </p>
                </div>
            </div>
        </div>

        <!-- FORMULARIO -->
        <div class="col-md-7">
            <div class="form-card">
                <h5 style="font-family:'Playfair Display',serif;color:var(--cafe-oscuro);margin-bottom:1.5rem;">
                    Envíanos un mensaje
                </h5>

                <?php if ($mensaje): ?>
                <div class="alert-<?php echo $tipoMsg; ?> p-3 mb-4 rounded">
                    <?php echo $mensaje; ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="contacto.php" novalidate id="formContacto">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nombre" class="form-label">
                                <i class="fas fa-user me-1"></i>Nombre completo *
                            </label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                   placeholder="Tu nombre"
                                   value="<?php echo htmlspecialchars($formData['nombre']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="correo" class="form-label">
                                <i class="fas fa-envelope me-1"></i>Correo electrónico *
                            </label>
                            <input type="email" class="form-control" id="correo" name="correo"
                                   placeholder="tucorreo@email.com"
                                   value="<?php echo htmlspecialchars($formData['correo']); ?>" required>
                        </div>

                        <div class="col-12">
                            <label for="asunto" class="form-label">
                                <i class="fas fa-tag me-1"></i>Asunto *
                            </label>
                            <input type="text" class="form-control" id="asunto" name="asunto"
                                   placeholder="¿De qué se trata tu mensaje?"
                                   value="<?php echo htmlspecialchars($formData['asunto']); ?>" required>
                        </div>

                        <div class="col-12">
                            <label for="comentario" class="form-label">
                                <i class="fas fa-comment me-1"></i>Comentario *
                            </label>
                            <textarea class="form-control" id="comentario" name="comentario"
                                      rows="5" placeholder="Escribe tu mensaje aquí..." required><?php echo htmlspecialchars($formData['comentario']); ?></textarea>
                            <div class="d-flex justify-content-end mt-1">
                                <small id="contadorChars" style="color:#aaa;">0 caracteres</small>
                            </div>
                        </div>

                        <div class="col-12 text-center mt-2">
                            <button type="submit" class="btn-enviar">
                                <i class="fas fa-paper-plane me-2"></i>Enviar Mensaje
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
// Contador de caracteres en el textarea
const textarea  = document.getElementById('comentario');
const contador  = document.getElementById('contadorChars');
if (textarea && contador) {
    const actualizar = () => {
        const n = textarea.value.length;
        contador.textContent = n + ' caracter' + (n !== 1 ? 'es' : '');
        contador.style.color = n < 10 ? '#e74c3c' : '#888';
    };
    textarea.addEventListener('input', actualizar);
    actualizar();
}

// Validación JS antes de enviar
document.getElementById('formContacto').addEventListener('submit', function(e) {
    const nombre     = document.getElementById('nombre').value.trim();
    const correo     = document.getElementById('correo').value.trim();
    const asunto     = document.getElementById('asunto').value.trim();
    const comentario = document.getElementById('comentario').value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!nombre || !correo || !asunto || !comentario) {
        e.preventDefault();
        alert('⚠️ Por favor completa todos los campos obligatorios.');
        return;
    }
    if (!emailRegex.test(correo)) {
        e.preventDefault();
        alert('⚠️ Por favor ingresa un correo electrónico válido.');
        return;
    }
    if (comentario.length < 10) {
        e.preventDefault();
        alert('⚠️ El comentario debe tener al menos 10 caracteres.');
    }
});
</script>

<?php require_once 'footer.php'; ?>
