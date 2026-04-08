<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'dblibreria');
define('DB_USER', 'root');       // Cambia según tu servidor
define('DB_PASS', '');           // Cambia según tu servidor
define('DB_CHARSET', 'utf8');

function getConexion() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        return $pdo;
    } catch (PDOException $e) {
        die("<div style='text-align:center;padding:40px;font-family:sans-serif;'>
                <h2 style='color:#c0392b;'>⚠️ Error de conexión</h2>
                <p>No se pudo conectar a la base de datos.</p>
                <small>" . $e->getMessage() . "</small>
             </div>");
    }
}
?>
