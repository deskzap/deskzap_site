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

    /**
     * Facebook Embedded Signup Callback Page
     * URI de redirecionamento para WhatsApp Embedded Signup
     * Acessível apenas via link direto (não aparece no menu)
     * @see https://developers.facebook.com/documentation/business-messaging/whatsapp/embedded-signup/implementation
     */
    public function facebookCallback() {
        $data = [
            'title' => 'Facebook Embedded Signup - Deskzap',
            'fb_app_id' => '1328457051917921',
            'fb_config_id' => '1159592356257311',
            'fb_sdk_version' => 'v24.0',
            'extra_scripts' => '<script src="' . BASE_URL . '/js/particles-init.js?v=' . time() . '"></script>'
        ];
        $this->view('facebook_callback', $data);
    }

    /**
     * Facebook Token Exchange Endpoint
     * Recebe o código OAuth e troca por um access token via Graph API
     * POST /facebook-token-exchange
     * Body: { "code": "AUTH_CODE", "phone_number_id": "...", "waba_id": "..." }
     */
    public function facebookTokenExchange() {
        header('Content-Type: application/json');
        
        // Only accept POST requests
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            exit;
        }
        
        // Get input data
        $input = json_decode(file_get_contents('php://input'), true);
        $code = $input['code'] ?? null;
        $phoneNumberId = $input['phone_number_id'] ?? null;
        $wabaId = $input['waba_id'] ?? null;
        
        if (empty($code)) {
            http_response_code(400);
            echo json_encode(['error' => 'Authorization code is required']);
            exit;
        }
        
        // Facebook App credentials (stored securely on backend)
        $appId = '1328457051917921';
        $appSecret = 'a837dd870e3c6bbc00f25d712142da87';
        
        // URL da página onde ocorreu o login (deve ser exata para o match do Facebook)
        // Recebe do frontend para garantir consistência
        $baseRedirectUri = $input['redirect_uri'] ?? 'https://deskzap.com.br/public/redirect';
        
        // Variações para tentar (Facebook é estrito com trailing slashes e www)
        // O SDK JS pode usar URLs internas ou vazias dependendo do fluxo
        $redirectUrisToTry = array_unique([
            $baseRedirectUri,
            rtrim($baseRedirectUri, '/') . '/',
            rtrim($baseRedirectUri, '/'),
            'https://deskzap.com.br/public/redirect',
            '', // Tentar sem redirect_uri (comum para códigos via SDK)
            'https://www.facebook.com/connect/login_success.html',
             // URL interna mencionada pelo usuário como possível origem do SDK
            'https://developers.facebook.com/es/oauth/callback/' 
        ]);

        $tokenData = null;
        $attemptLogs = []; // Array para guardar o resultado de cada tentativa

        foreach ($redirectUrisToTry as $index => $uri) {
            $url = "https://graph.facebook.com/v24.0/oauth/access_token";
            $data = [
                "client_id" => $appId,
                "client_secret" => $appSecret,
                "grant_type" => "authorization_code",
                "redirect_uri" => $uri,
                "code" => $code
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Deskzap-Agent/1.0'); // Identificação opcional, boa prática
            
            $response = curl_exec($ch);
            curl_close($ch);

            $responseData = json_decode($response, true);
            
            // Logar resultado da tentativa
            $attemptLogs[] = [
                'uri_used' => $uri,
                'http_response' => $responseData,
                'status' => isset($responseData['access_token']) ? 'SUCCESS' : 'FAILED'
            ];

            if (isset($responseData['access_token'])) {
                $tokenData = $responseData;
                break; // Sucesso!
            }
        }

        if (!$tokenData) {
            http_response_code(400);
            echo json_encode([
                'error' => 'Token exchange failed after retries',
                'facebook_error' => $lastError['error'] ?? null,
                'tried_uris' => $redirectUrisToTry
            ]);
            exit;
        }

        
        // Success! We have the token.
        $accessToken = $tokenData['access_token'];
        
        // Success! We have the token.
        $accessToken = $tokenData['access_token'];
        
        // Fallback: If WABA ID or Phone ID is missing, fetch from Graph API using cURL for robustness
        if (empty($wabaId) || empty($phoneNumberId)) {
            // Function to execute cURL GET
            $fetchGraphData = function($url) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 10);
                $resp = curl_exec($ch);
                curl_close($ch);
                return json_decode($resp, true);
            };

            // 1. Fetch WABA ID (GET /me/whatsapp_business_accounts)
            if (empty($wabaId)) {
                $wabaUrl = "https://graph.facebook.com/v24.0/me?fields=whatsapp_business_accounts&access_token={$accessToken}";
                $wabaData = $fetchGraphData($wabaUrl);
                
                if (!empty($wabaData['whatsapp_business_accounts']['data'][0]['id'])) {
                    $wabaId = $wabaData['whatsapp_business_accounts']['data'][0]['id'];
                }
            }

            // 2. Fetch Phone Number ID (GET /{waba_id}/phone_numbers)
            if (!empty($wabaId) && empty($phoneNumberId)) {
                $phoneUrl = "https://graph.facebook.com/v24.0/{$wabaId}/phone_numbers?access_token={$accessToken}";
                $phoneData = $fetchGraphData($phoneUrl);
                
                if (!empty($phoneData['data'][0]['id'])) {
                     $phoneNumberId = $phoneData['data'][0]['id'];
                }
            }
        }
        
        // Return the token data along with WABA info (either from input or fetched)
        $result = [
            'success' => true,
            'access_token' => $tokenData['access_token'] ?? null,
            'token_type' => $tokenData['token_type'] ?? 'bearer',
            'expires_in' => $tokenData['expires_in'] ?? null,
            'phone_number_id' => $phoneNumberId,
            'waba_id' => $wabaId,
            'fetched_automatically' => (empty($input['waba_id']) && !empty($wabaId)),
            'message' => 'Token exchange successful! Use this access token to make WhatsApp API calls.'
        ];
        
        echo json_encode($result);
        exit;
    }
}
