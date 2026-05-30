<?php
// Database connection configuration
$host = '127.0.0.1';
$username = 'root';
$password = '';
$dbname = 'rentra_db';

$pdo = null;

// Retry logic for connection
$maxRetries = 3;
$retryCount = 0;
$connected = false;

while ($retryCount < $maxRetries && !$connected) {
    try {
        // Try to connect to existing database
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            )
        );
        $connected = true;
    } catch (PDOException $e) {
        // If database doesn't exist, create it
        if ($e->getCode() == 1049) {
            try {
                $pdoRoot = new PDO(
                    "mysql:host=$host;charset=utf8mb4",
                    $username,
                    $password,
                    array(
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    )
                );
                
                // Create database
                $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
                
                // Read and execute SQL file
                $sqlFile = dirname(__DIR__) . '/database.sql';
                if (file_exists($sqlFile)) {
                    $sql = file_get_contents($sqlFile);
                    $pdoRoot->exec($sql);
                }
                
                // Now connect to the created database
                $pdo = new PDO(
                    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                    $username,
                    $password,
                    array(
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    )
                );
                $connected = true;
            } catch (PDOException $ex) {
                error_log("Database setup failed: " . $ex->getMessage());
                $retryCount++;
                if ($retryCount < $maxRetries) {
                    sleep(1); // Wait 1 second before retry
                }
            }
        } else {
            // Other connection errors
            error_log("Database connection failed: " . $e->getMessage());
            $retryCount++;
            if ($retryCount < $maxRetries) {
                sleep(1); // Wait 1 second before retry
            }
        }
    }
}

if (!$connected) {
    http_response_code(500);
    die(json_encode([
        'status' => 'error',
        'message' => 'Database connection failed after retries'
    ]));
}
?>

