<?php

namespace App\Controllers;

use App\Core\Controller;

class AdminController extends Controller {
    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    public function index() {
        $this->view('admin/dashboard', ['title' => 'Admin Dashboard']);
    }

    public function listPages() {
        $pageModel = new \App\Models\Page();
        $pages = $pageModel->getAll();
        $this->view('admin/pages_list', ['title' => 'Gerenciar Páginas', 'pages' => $pages]);
    }

    public function editPage() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '/admin/pages');
            exit;
        }
        
        $pageModel = new \App\Models\Page();
        $page = $pageModel->getById($id);
        
        if (!$page) {
            die('Página não encontrada');
        }

        $this->view('admin/pages_edit', ['title' => 'Editar Página', 'page' => $page]);
    }

    public function updatePage() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $data = [
                'title' => $_POST['title'],
                'content' => $_POST['content'], // Using HTML content from textarea/editor
                'meta_description' => $_POST['meta_description']
            ];

            $pageModel = new \App\Models\Page();
            $pageModel->update($id, $data);
            
            header("Location: " . BASE_URL . "/admin/pages/edit?id=$id&success=1");
            exit;
        }
    }
    public function settings() {
        $settingModel = new \App\Models\Setting();
        $settings = $settingModel->getAll();
        $this->view('admin/settings', ['title' => 'Configurações', 'settings' => $settings]);
    }

    public function updateSettings() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $settingModel = new \App\Models\Setting();
            
            // Chat Settings
            $settingModel->set('chat_enabled', isset($_POST['chat_enabled']) ? '1' : '0');
            $settingModel->set('chat_webhook', $_POST['chat_webhook'] ?? '');
            $settingModel->set('whatsapp_number', $_POST['whatsapp_number'] ?? '');
            
            header('Location: ' . BASE_URL . '/admin/settings?success=1');
            exit;
        }
    }
}
