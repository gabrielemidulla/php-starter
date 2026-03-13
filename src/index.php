<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Starter</title>
</head>
<body>
    <h1>🚀 PHP Starter</h1>

    <div class="status ok">
        ✅ PHP <?= phpversion() ?> is running
    </div>

    <?php
    $host = getenv('MYSQL_HOST') ?: 'mysql';
    $port = getenv('MYSQL_PORT') ?: '3306';
    $db   = getenv('MYSQL_DATABASE') ?: 'php_commerce';
    $user = getenv('MYSQL_USER') ?: 'app_user';
    $pass = getenv('MYSQL_PASSWORD') ?: 'app_password';

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        echo '<div class="status ok">✅ MySQL connected — Server: ' . htmlspecialchars($pdo->getAttribute(PDO::ATTR_SERVER_INFO)) . '</div>';
    } catch (PDOException $e) {
        echo '<div class="status err">❌ MySQL connection failed: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    ?>
</body>
</html>
