<?php
require_once __DIR__ . '/config/config.php';

// Force localhost for execution
putenv('DB_HOST=localhost');
putenv('DB_USER=root');
putenv('DB_PASS=');

try {
    $dsn = "mysql:host=localhost;dbname=deskzap;charset=utf8mb4";
    $pdo = new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // Create Settings Table
    $sql = "CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(50) NOT NULL UNIQUE,
        setting_value TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    echo "Tabela 'settings' criada ou já existente.\n";

    // Insert Default Values
    $defaults = [
        'chat_enabled' => '0',
        'chat_webhook' => '',
        'chat_welcome_msg' => 'Olá! Como posso ajudar você hoje?'
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    
    foreach ($defaults as $key => $val) {
        $stmt->execute([$key, $val]);
    }
    echo "Configurações padrão inseridas.\n";

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
