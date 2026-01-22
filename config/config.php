<?php

class DatabaseConfig {
    public static function getConnection() {
    
        // Configuration Priorities:
        // 1. Environment Variables (Best for Docker/Production)
        // 2. Hardcoded values below (Fallback/Local)

        $host = getenv('DB_HOST') ?: 'mysql'; // Default to 'mysql' as set by user, or 'localhost' if preferred
        $db   = getenv('DB_NAME') ?: 'deskzap';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '87dfgflkhjlkdfjngIOUHDF98679DG¨Dgd7hgDSgd7HGdFHFGF90YFkj';
        
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e) {
            // In production, log this instead of showing
            die("Database Connection Failed: " . $e->getMessage()); 
        }
    }
}
