<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Meta Domain Verification -->
    <meta name="facebook-domain-verification" content="gc24lxmzt55wfwbo8al5ccec6z79ej" />
    <title><?= $title ?? 'Deskzap' ?></title>
    <!-- Favicon Fixed -->
    <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/images/logo.svg">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>/css/style.css?v=<?= time() ?>" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .floating-buttons {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .float-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
            text-decoration: none;
        }
        .float-btn:hover {
            transform: scale(1.1);
            color: white;
        }
        .btn-whatsapp {
            background-color: #25D366;
        }
        .btn-chat {
            background-color: var(--primary-color); 
            /* Neon color */
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand text-neon fw-bold" href="<?= BASE_URL ?>/">
                <img src="<?= BASE_URL ?>/images/logo.svg" alt="Deskzap" height="40" class="d-inline-block align-text-top me-2">
                DESKZAP
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/solucoes">Soluções</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/aplicacoes">Aplicações</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/sobre">Sobre</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/contato">Contato</a></li>
                    
                    <!-- Login Button -->
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-neon btn-sm px-4 rounded-pill fw-bold" href="<?= BASE_URL ?>/login">
                            <i class="fa-solid fa-user-lock me-2"></i> Área do Cliente
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php 
        if (isset($content)) {
            echo $content;
        }
        ?>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="text-neon">DESKZAP</h5>
                    <p class="small">Revolucionando a automação empresarial.</p>
                </div>
                <div class="col-md-4">
                    <h5>Links Úteis</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= BASE_URL ?>/terms" class="text-white text-decoration-none">Termos de Serviço</a></li>
                        <li><a href="<?= BASE_URL ?>/privacy" class="text-white text-decoration-none">Política de Privacidade</a></li>
                        <li><a href="<?= BASE_URL ?>/deletion" class="text-white text-decoration-none">Exclusão de Dados</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contato</h5>
                    <p class="small">contato@deskzap.com</p>
                </div>
            </div>
            <hr class="border-secondary">
            <p class="small text-muted mb-0">&copy; <?= date('Y') ?> Deskzap Automações. Todos os direitos reservados.</p>
        </div>
    </footer>

    <!-- Floating Buttons -->
    <?php
    $enabled = '0';
    try {
        // Safe check without crashing if table doesnt exist yet
        $pdo = \DatabaseConfig::getConnection(); 
        $stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'chat_enabled'");
        if ($stmt) {
             $row = $stmt->fetch();
             $enabled = $row ? $row['setting_value'] : '0';
        }
    } catch (Exception $e) {}
    
    // WhatsApp Number (Default)
    $wa_num = '27997604184';
    try {
         $stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'whatsapp_number'");
         if($stmt) { $r = $stmt->fetch(); if($r) $wa_num = $r['setting_value']; }
    } catch(Exception $e) {}
    ?>

    <div class="floating-buttons">
        <!-- WhatsApp -->
        <a href="https://wa.me/<?= $wa_num ?>" target="_blank" class="float-btn btn-whatsapp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
        
        <!-- Chat Toggle (Only if enabled) -->
        <?php if ($enabled == '1'): ?>
        <a href="#" onclick="toggleChat(); return false;" class="float-btn btn-chat p-0 overflow-visible position-relative" style="border: 2px solid #fff;">
            <img src="<?= BASE_URL ?>/images/atendente-chat.png" alt="Chat" class="w-100 h-100 rounded-circle" style="object-fit: cover;">
            <div class="floating-status-dot"></div>
        </a>
        <?php endif; ?>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2.11.0/tsparticles.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>/js/chat-widget.js?v=<?= time() ?>"></script>
    <?php if (isset($extra_scripts)) echo $extra_scripts; ?>
</body>
</html>
