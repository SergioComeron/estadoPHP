<?php
// ====================================
// DIAGNÓSTICO COMPLETO DE PHP
// ====================================

// ====================================
// CONFIGURACIÓN DE MANEJO DE ERRORES
// ====================================
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', '/opt/homebrew/var/log/php_errors.log');

// Función para manejar errores fatales y SIGSEGV
function handleFatalError() {
    $error = error_get_last();
    if ($error !== NULL && ($error['type'] & (E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR))) {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] FATAL ERROR DETECTED:\n";
        $logMessage .= "Type: " . $error['type'] . "\n";
        $logMessage .= "Message: " . $error['message'] . "\n";
        $logMessage .= "File: " . $error['file'] . "\n";
        $logMessage .= "Line: " . $error['line'] . "\n";
        $logMessage .= "Memory Usage: " . memory_get_usage(true) . " bytes\n";
        $logMessage .= "Peak Memory: " . memory_get_peak_usage(true) . " bytes\n";
        $logMessage .= "Process ID: " . getmypid() . "\n";
        $logMessage .= "----------------------------------------\n";
        
        // Escribir al log de errores
        error_log($logMessage);
        
        // También intentar escribir a un archivo específico
        @file_put_contents('/opt/homebrew/var/www/pruebaswarp/crash_log.txt', $logMessage, FILE_APPEND | LOCK_EX);
        
        // Mostrar mensaje de error si es posible
        if (!headers_sent()) {
            http_response_code(500);
            echo "<h1 style='color: red;'>💥 ERROR CRÍTICO DETECTADO</h1>";
            echo "<p>Se ha detectado un error fatal. Revisa los logs para más detalles.</p>";
            echo "<pre>" . htmlspecialchars($logMessage) . "</pre>";
        }
    }
}

// Registrar el manejador de errores fatales
register_shutdown_function('handleFatalError');

// Función personalizada para manejar errores no fatales
function customErrorHandler($severity, $message, $file, $line) {
    $logMessage = "[" . date('Y-m-d H:i:s') . "] ERROR:\n";
    $logMessage .= "Severity: $severity\n";
    $logMessage .= "Message: $message\n";
    $logMessage .= "File: $file\n";
    $logMessage .= "Line: $line\n";
    $logMessage .= "Memory Usage: " . memory_get_usage(true) . " bytes\n";
    $logMessage .= "Process ID: " . getmypid() . "\n";
    $logMessage .= "----------------------------------------\n";
    
    error_log($logMessage);
    @file_put_contents('/opt/homebrew/var/www/pruebaswarp/error_log.txt', $logMessage, FILE_APPEND | LOCK_EX);
    
    return false; // Permite que PHP continue con su manejo normal de errores
}

// Registrar el manejador de errores personalizado
set_error_handler('customErrorHandler');

// Función para manejar excepciones no capturadas
function handleUncaughtException($exception) {
    $logMessage = "[" . date('Y-m-d H:i:s') . "] UNCAUGHT EXCEPTION:\n";
    $logMessage .= "Message: " . $exception->getMessage() . "\n";
    $logMessage .= "File: " . $exception->getFile() . "\n";
    $logMessage .= "Line: " . $exception->getLine() . "\n";
    $logMessage .= "Stack trace:\n" . $exception->getTraceAsString() . "\n";
    $logMessage .= "Memory Usage: " . memory_get_usage(true) . " bytes\n";
    $logMessage .= "Process ID: " . getmypid() . "\n";
    $logMessage .= "----------------------------------------\n";
    
    error_log($logMessage);
    @file_put_contents('/opt/homebrew/var/www/pruebaswarp/exception_log.txt', $logMessage, FILE_APPEND | LOCK_EX);
    
    if (!headers_sent()) {
        http_response_code(500);
        echo "<h1 style='color: red;'>💥 EXCEPCIÓN NO MANEJADA</h1>";
        echo "<pre>" . htmlspecialchars($logMessage) . "</pre>";
    }
}

// Registrar el manejador de excepciones
set_exception_handler('handleUncaughtException');

echo "<h1>🔍 Diagnóstico PHP - Pruebas Warp</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
    .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .success { color: #28a745; font-weight: bold; }
    .error { color: #dc3545; font-weight: bold; }
    .warning { color: #ffc107; font-weight: bold; }
    .info { background: #e3f2fd; padding: 10px; border-radius: 4px; margin: 10px 0; }
    .section { margin: 20px 0; border-bottom: 1px solid #ddd; padding-bottom: 15px; }
    table { width: 100%; border-collapse: collapse; margin: 10px 0; }
    th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
    th { background-color: #f2f2f2; }
</style>";

echo "<div class='container'>";

// ====================================
// 1. INFORMACIÓN BÁSICA DE PHP
// ====================================
echo "<div class='section'>";
echo "<h2>📋 Información Básica</h2>";
echo "<div class='info'>";
echo "<strong>Versión PHP:</strong> " . phpversion() . "<br>";
echo "<strong>Fecha/Hora actual:</strong> " . date('Y-m-d H:i:s') . "<br>";
echo "<strong>Sistema Operativo:</strong> " . php_uname() . "<br>";
echo "<strong>Memoria límite:</strong> " . ini_get('memory_limit') . "<br>";
echo "<strong>Tiempo máximo ejecución:</strong> " . ini_get('max_execution_time') . " segundos<br>";
echo "<strong>Upload máximo:</strong> " . ini_get('upload_max_filesize') . "<br>";
echo "</div>";
echo "</div>";

// ====================================
// 2. PRUEBAS DE FUNCIONES BÁSICAS
// ====================================
echo "<div class='section'>";
echo "<h2>⚙️ Pruebas de Funciones Básicas</h2>";

// Variables
$test_var = "PHP funciona correctamente";
echo "<strong>Variables:</strong> <span class='success'>✓ $test_var</span><br>";

// Arrays
$test_array = array("uno", "dos", "tres");
echo "<strong>Arrays:</strong> <span class='success'>✓ " . implode(", ", $test_array) . "</span><br>";

// Bucles
$count = 0;
for($i = 1; $i <= 5; $i++) {
    $count += $i;
}
echo "<strong>Bucles (suma 1-5):</strong> <span class='success'>✓ $count</span><br>";

// Funciones
function test_function($param) {
    return "Función ejecutada con: $param";
}
echo "<strong>Funciones:</strong> <span class='success'>✓ " . test_function("parámetro") . "</span><br>";
echo "</div>";

// ====================================
// 3. PRUEBAS DE CONEXIÓN Y EXTENSIONES
// ====================================
echo "<div class='section'>";
echo "<h2>🔌 Extensiones y Conectividad</h2>";

// Extensiones importantes para Moodle
$extensions = array(
    'mysqli' => 'Base de datos MySQL',
    'pgsql' => 'Base de datos PostgreSQL', 
    'curl' => 'Conexiones HTTP',
    'gd' => 'Manipulación de imágenes',
    'zip' => 'Archivos ZIP',
    'xml' => 'Procesamiento XML',
    'json' => 'Procesamiento JSON',
    'mbstring' => 'Cadenas multibyte',
    'openssl' => 'Encriptación SSL',
    'session' => 'Sesiones'
);

echo "<table>";
echo "<tr><th>Extensión</th><th>Descripción</th><th>Estado</th></tr>";
foreach($extensions as $ext => $desc) {
    $status = extension_loaded($ext) ? "<span class='success'>✓ Disponible</span>" : "<span class='error'>✗ No disponible</span>";
    echo "<tr><td>$ext</td><td>$desc</td><td>$status</td></tr>";
}
echo "</table>";
echo "</div>";

// ====================================
// 4. PRUEBA DE SESIONES
// ====================================
echo "<div class='section'>";
echo "<h2>🔐 Prueba de Sesiones</h2>";
session_start();
if(!isset($_SESSION['test_counter'])) {
    $_SESSION['test_counter'] = 0;
}
$_SESSION['test_counter']++;
echo "<strong>Contador de sesión:</strong> <span class='success'>✓ " . $_SESSION['test_counter'] . " (recarga la página para ver el incremento)</span><br>";
echo "<strong>ID de sesión:</strong> " . session_id() . "<br>";
echo "</div>";

// ====================================
// 5. PRUEBA DE ARCHIVOS
// ====================================
echo "<div class='section'>";
echo "<h2>📁 Prueba de Archivos</h2>";
$test_file = "test_write.txt";
$test_content = "Prueba de escritura - " . date('Y-m-d H:i:s');

if(file_put_contents($test_file, $test_content)) {
    echo "<strong>Escritura de archivos:</strong> <span class='success'>✓ Exitosa</span><br>";
    if(file_exists($test_file)) {
        $read_content = file_get_contents($test_file);
        echo "<strong>Lectura de archivos:</strong> <span class='success'>✓ $read_content</span><br>";
        unlink($test_file); // Limpiar archivo de prueba
        echo "<strong>Eliminación de archivos:</strong> <span class='success'>✓ Exitosa</span><br>";
    }
} else {
    echo "<strong>Escritura de archivos:</strong> <span class='error'>✗ Falló</span><br>";
}
echo "</div>";

// ====================================
// 6. PRUEBA DE JSON
// ====================================
echo "<div class='section'>";
echo "<h2>📊 Prueba de JSON</h2>";
$test_data = array(
    'nombre' => 'Prueba PHP',
    'version' => phpversion(),
    'timestamp' => time()
);
$json_encoded = json_encode($test_data);
$json_decoded = json_decode($json_encoded, true);

echo "<strong>Codificación JSON:</strong> <span class='success'>✓ $json_encoded</span><br>";
echo "<strong>Decodificación JSON:</strong> <span class='success'>✓ " . print_r($json_decoded, true) . "</span><br>";
echo "</div>";

// ====================================
// 7. INFORMACIÓN DEL SERVIDOR
// ====================================
echo "<div class='section'>";
echo "<h2>🌐 Información del Servidor Web</h2>";
echo "<table>";
echo "<tr><th>Variable</th><th>Valor</th></tr>";
$server_vars = array('SERVER_SOFTWARE', 'SERVER_NAME', 'SERVER_PORT', 'REQUEST_METHOD', 'HTTP_HOST', 'REQUEST_URI');
foreach($server_vars as $var) {
    $value = isset($_SERVER[$var]) ? $_SERVER[$var] : 'No definida';
    echo "<tr><td>$var</td><td>$value</td></tr>";
}
echo "</table>";
echo "</div>";

// ====================================
// 8. DETECCIÓN DE ERRORES SIGSEGV Y CRASHES
// ====================================
echo "<div class='section'>";
echo "<h2>🚨 Detección de Errores Críticos y SIGSEGV</h2>";

// Verificar archivos de log de errores (rutas reales de Homebrew)
$error_logs = array(
    '/opt/homebrew/var/log/php-fpm.log' => 'Log de PHP-FPM (donde aparecen los SIGSEGV)',
    '/opt/homebrew/var/log/httpd/error_log' => 'Log de errores de Apache/httpd',
    '/opt/homebrew/var/log/httpd/access_log' => 'Log de acceso de Apache/httpd',
    '/opt/homebrew/var/www/pruebaswarp/crash_log.txt' => 'Log de crashes detectados por este script',
    '/opt/homebrew/var/www/pruebaswarp/error_log.txt' => 'Log de errores de este script',
    '/opt/homebrew/var/www/pruebaswarp/exception_log.txt' => 'Log de excepciones de este script'
);

echo "<h3>📋 Estado de Logs de Errores:</h3>";
echo "<table>";
echo "<tr><th>Archivo de Log</th><th>Descripción</th><th>Estado</th><th>Tamaño</th><th>Última Modificación</th></tr>";

foreach($error_logs as $log_path => $description) {
    if (file_exists($log_path)) {
        $size = filesize($log_path);
        $last_modified = date('Y-m-d H:i:s', filemtime($log_path));
        $status = "<span class='success'>✓ Existe</span>";
        
        // Verificar si el archivo tiene contenido reciente
        $recent_errors = false;
        if ($size > 0) {
            $recent_time = time() - 3600; // Últimas 2 horas
            if (filemtime($log_path) > $recent_time) {
                $status .= " <span class='warning'>⚠️ Actividad reciente</span>";
                $recent_errors = true;
            }
        }
        
        echo "<tr><td>$log_path</td><td>$description</td><td>$status</td><td>" . number_format($size) . " bytes</td><td>$last_modified</td></tr>";
        
        // Si hay errores recientes, mostrar las últimas líneas
        if ($recent_errors && $size > 0 && $size < 50000) { // Solo si el archivo no es demasiado grande
            $content = file_get_contents($log_path);
            $lines = explode("\n", $content);
            $recent_lines = array_slice($lines, -10); // Últimas 10 líneas
            
            echo "<tr><td colspan='5'><strong>Últimas entradas del log:</strong><br>";
            echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 4px; max-height: 200px; overflow-y: auto;'>";
            foreach($recent_lines as $line) {
                if (trim($line)) {
                    // Resaltar líneas que contengan palabras clave de errores críticos
                    if (stripos($line, 'SIGSEGV') !== false || 
                        stripos($line, 'segmentation fault') !== false ||
                        stripos($line, 'signal 11') !== false ||
                        stripos($line, 'child') !== false && stripos($line, 'exited') !== false) {
                        echo "<span style='color: red; font-weight: bold;'>" . htmlspecialchars($line) . "</span>\n";
                    } else {
                        echo htmlspecialchars($line) . "\n";
                    }
                }
            }
            echo "</pre></td></tr>";
        }
    } else {
        echo "<tr><td>$log_path</td><td>$description</td><td><span class='warning'>⚠️ No existe</span></td><td>-</td><td>-</td></tr>";
    }
}

echo "</table>";

// Información del proceso actual
echo "<h3>🔍 Información del Proceso Actual:</h3>";
echo "<div class='info'>";
echo "<strong>Process ID:</strong> " . getmypid() . "<br>";
echo "<strong>Memoria actual:</strong> " . number_format(memory_get_usage(true)) . " bytes<br>";
echo "<strong>Pico de memoria:</strong> " . number_format(memory_get_peak_usage(true)) . " bytes<br>";
echo "<strong>Límite de memoria:</strong> " . ini_get('memory_limit') . "<br>";
echo "<strong>Tiempo de ejecución:</strong> " . ini_get('max_execution_time') . " segundos<br>";
echo "<strong>Usuario del proceso:</strong> " . (function_exists('posix_getpwuid') ? posix_getpwuid(posix_geteuid())['name'] : 'N/A') . "<br>";
echo "</div>";

// Prueba de detección de errores
echo "<h3>🧪 Prueba de Detección de Errores:</h3>";
echo "<p>Este script está ahora configurado para:</p>";
echo "<ul>";
echo "<li>✅ Capturar errores fatales (incluyendo SIGSEGV)</li>";
echo "<li>✅ Logear información detallada sobre crashes</li>";
echo "<li>✅ Mostrar información del proceso que falla</li>";
echo "<li>✅ Escribir logs en múltiples ubicaciones</li>";
echo "<li>✅ Manejar excepciones no capturadas</li>";
echo "</ul>";

// Información sobre cómo interpretar SIGSEGV
echo "<div class='info'>";
echo "<h4>ℹ️ Sobre errores SIGSEGV (Signal 11):</h4>";
echo "<p><strong>SIGSEGV</strong> significa <em>Segmentation Violation</em> y ocurre cuando:</p>";
echo "<ul>";
echo "<li>El proceso intenta acceder a memoria que no le pertenece</li>";
echo "<li>Hay un bug en el código C de PHP o sus extensiones</li>";
echo "<li>Una extensión de PHP está corrupta o mal compilada</li>";
echo "<li>Hay un problema con la asignación de memoria</li>";
echo "</ul>";
echo "<p><strong>Si ves 'child exited on signal 11', revisa:</strong></p>";
echo "<ul>";
echo "<li>Los logs generados por este script</li>";
echo "<li>Qué extensiones de PHP estaban cargadas</li>";
echo "<li>Si el problema ocurre con código específico</li>";
echo "<li>La configuración de memoria de PHP</li>";
echo "</ul>";
echo "</div>";

echo "</div>";

// ====================================
// 9. RESUMEN
// ====================================
echo "<div class='section'>";
echo "<h2>📋 Resumen del Diagnóstico</h2>";
echo "<div class='info'>";
echo "<h3 class='success'>✅ PHP está funcionando correctamente</h3>";
echo "<p>Si ves este mensaje, PHP está procesando correctamente en tu servidor Apache.</p>";
echo "<p><strong>Si Moodle falla pero esto funciona, el problema está en:</strong></p>";
echo "<ul>";
echo "<li>Configuración específica de Moodle</li>";
echo "<li>Base de datos de Moodle</li>";
echo "<li>Permisos de archivos de Moodle</li>";
echo "<li>Configuración del config.php de Moodle</li>";
echo "</ul>";
echo "</div>";
echo "</div>";

echo "</div>";
?>
