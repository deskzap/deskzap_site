<?php

namespace App\Models;

use App\Core\Model;

class Setting extends Model {
    
    public function get($key) {
        $stmt = $this->db->prepare("SELECT setting_value FROM settings WHERE setting_key = :key");
        $stmt->execute(['key' => $key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : null;
    }

    public function set($key, $value) {
        // Check if exists
        $stmt = $this->db->prepare("SELECT id FROM settings WHERE setting_key = :key");
        $stmt->execute(['key' => $key]);
        
        if ($stmt->fetch()) {
            $update = $this->db->prepare("UPDATE settings SET setting_value = :value WHERE setting_key = :key");
            return $update->execute(['value' => $value, 'key' => $key]);
        } else {
            $insert = $this->db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)");
            return $insert->execute(['key' => $key, 'value' => $value]);
        }
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT setting_key, setting_value FROM settings");
        return $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);
    }
}
