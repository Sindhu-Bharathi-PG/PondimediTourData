<?php
function get_db_connection() {
    // Try environment variables first (Production)
    if (getenv('DB_HOST')) {
        $host = getenv('DB_HOST');
        $port = getenv('DB_PORT');
        $name = getenv('DB_NAME');
        $user = getenv('DB_USER');
        $password = getenv('DB_PASSWORD');
    } 
    // Fallback to database.ini (Local Development)
    elseif (file_exists(__DIR__ . '/database.ini')) {
        $config = parse_ini_file(__DIR__ . '/database.ini', true);
        if ($config && isset($config['database'])) {
            $host = $config['database']['host'];
            $port = $config['database']['port'];
            $name = $config['database']['name'];
            $user = $config['database']['user'];
            $password = $config['database']['password'];
        }
    }

    if (!isset($host)) {
        // Return JSON error for API calls
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Database configuration not found.']);
            exit;
        }
        throw new Exception('Database configuration not found.');
    }

    // Check if PostgreSQL extension is loaded
    if (!function_exists('pg_connect')) {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'PostgreSQL extension (pgsql) is not enabled on this server.']);
            exit;
        }
        throw new Exception('PostgreSQL extension (pgsql) is not enabled.');
    }

    // Extract endpoint ID for Neon (if applicable)
    $endpoint = explode('.', $host)[0];
    
    $connectionString = sprintf(
        "host=%s port=%s dbname=%s user=%s password=%s sslmode=require options='project=%s'",
        $host, $port, $name, $user, $password, $endpoint
    );

    $conn = @pg_connect($connectionString);
    if (!$conn) {
        $error = error_get_last();
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Database connection failed. This hosting may block external database connections.']);
            exit;
        }
        throw new Exception('Database connection failed: ' . ($error['message'] ?? 'Unknown error'));
    }
    return $conn;
}
?>
