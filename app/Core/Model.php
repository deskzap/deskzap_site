<?php

namespace App\Core;

use DatabaseConfig;
use PDO;

class Model {
    protected $db;

    public function __construct() {
        $this->db = DatabaseConfig::getConnection();
    }
}
