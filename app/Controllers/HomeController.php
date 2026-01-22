<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;

class HomeController extends Controller {
    public function index() {
        // Fetch home content from DB or static
        // For now static concept + DB placeholder
        $data = [
            'title' => 'Deskzap Automações',
            'page_content' => 'Conteúdo dinâmico aqui',
            'extra_scripts' => '<script src="' . BASE_URL . '/js/particles-init.js?v=' . time() . '2"></script>'
        ];
        $this->view('home', $data);
    }

    // Temporary Setup for Production
    public function setupChat() {
        try {
            $pdo = \DatabaseConfig::getConnection();
            
            // Create Table
            $sql = "CREATE TABLE IF NOT EXISTS settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(50) NOT NULL UNIQUE,
                setting_value TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )";
            $pdo->exec($sql);
            
            // Insert Defaults
            $defaults = [
                'chat_enabled' => '1', // Enable by default now
                'chat_webhook' => '',
                'whatsapp_number' => '27997604184',
                'chat_welcome_msg' => 'Olá! Como posso ajudar você hoje?'
            ];
            
            $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
            foreach ($defaults as $k => $v) {
                $stmt->execute([$k, $v]);
            }
            
            echo "<h1>Tabela 'settings' criada com sucesso! 🚀</h1>";
            echo "<p>Agora a página de contatos deve funcionar.</p>";
            
        } catch (\PDOException $e) {
            die("Erro ao criar tabela: " . $e->getMessage());
        }
    }

    public function solucoes() {
        $data = ['title' => 'Nossas Soluções - Deskzap'];
        $this->view('solucoes', $data);
    }

    public function sobre() {
        $data = ['title' => 'Sobre Nós - Deskzap'];
        $this->view('sobre', $data);
    }

    public function aplicacoes() {
        $pageModel = new \App\Models\Page();
        $page = $pageModel->getBySlug('aplicacoes');

        if (!$page) {
            http_response_code(404);
            die("Página não encontrada.");
        }

        $data = [
            'title' => $page['title'],
            'page_content' => $page['content']
        ];
        
        $this->view('page_full', $data);
    }

    public function termo() { $this->terms(); } // Alias if needed
    
    public function terms() {
        $pageModel = new \App\Models\Page();
        $page = $pageModel->getBySlug('terms');
        $this->view('cms_page', ['title' => $page['title'], 'page_content' => $page['content']]);
    }

    public function privacy() {
        $pageModel = new \App\Models\Page();
        $page = $pageModel->getBySlug('privacy');
        $this->view('cms_page', ['title' => $page['title'], 'page_content' => $page['content']]);
    }

    public function deletion() {
        $pageModel = new \App\Models\Page();
        $page = $pageModel->getBySlug('deletion');
        $this->view('cms_page', ['title' => $page['title'], 'page_content' => $page['content']]);
    }

    // New Methods
    public function contato() {
        $settingModel = new \App\Models\Setting();
        $whatsapp = $settingModel->get('whatsapp_number') ?: '27997604184';
        
        $data = [
            'title' => 'Contato - Deskzap',
            'whatsapp' => $whatsapp
        ];
        $this->view('contato', $data);
    }

    public function chatProxy() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Content-Type: application/json');
            
            $input = json_decode(file_get_contents('php://input'), true);
            $message = $input['message'] ?? '';
            $sessionId = $input['sessionId'] ?? uniqid();

            if (empty($message)) {
                echo json_encode(['error' => 'Message required']);
                exit;
            }

            $settingModel = new \App\Models\Setting();
            $webhookUrl = $settingModel->get('chat_webhook');

            if (!$webhookUrl) {
                echo json_encode(['reply' => 'Chat não configurado no admin.']);
                exit;
            }

            // Call N8N
            $payload = json_encode(['message' => $message, 'sessionId' => $sessionId]);
            
            $ch = curl_init($webhookUrl);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return response
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // 10s timeout
            // Disable SSL verification for development if needed, but risky for prod
            // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            $response = curl_exec($ch);
            
            if (curl_errno($ch)) {
                $error = curl_error($ch);
                curl_close($ch);
                echo json_encode(['reply' => 'Erro interno ao conectar com a IA: ' . $error]);
                exit;
            }
            
            curl_close($ch);

            // N8N should return JSON with 'reply' key
            echo $response ?: json_encode(['reply' => 'Sem resposta do agente.']);
            exit;
        }
    }
}
