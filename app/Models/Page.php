<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Page extends Model {
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM pages ORDER BY title ASC");
        return $stmt->fetchAll();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM pages WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM pages WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function update($id, $data) {
        $sql = "UPDATE pages SET title = :title, content = :content, meta_description = :meta_description WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'title' => $data['title'],
            'content' => $data['content'],
            'meta_description' => $data['meta_description'],
            'id' => $id
        ]);
    }
}
