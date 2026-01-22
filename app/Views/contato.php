<?php
// Contato View
?>

<!-- Header -->
<section class="py-5 text-center bg-darker" style="padding-top: 120px !important;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Fale <span class="text-neon">Conosco</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 700px;">
            Estamos prontos para automatizar o seu negócio.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            
            <!-- Info Column -->
            <div class="col-lg-5 mb-5 mb-lg-0">
                <div class="card bg-dark border-glass p-4 mb-4">
                    <h3 class="text-white mb-4">Canais de Atendimento</h3>
                    
                    <div class="d-flex align-items-center mb-4 position-relative">
                        <div class="icon-square bg-darker text-neon me-3 p-3 rounded-circle">
                            <i class="fa-brands fa-whatsapp fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-1">WhatsApp</h5>
                            <p class="text-muted mb-0">Atendimento Rápido</p>
                            <a href="https://wa.me/<?= $whatsapp ?>" target="_blank" class="text-neon text-decoration-none stretched-link">
                                Iniciar Conversa
                            </a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-4 position-relative">
                        <div class="icon-square bg-darker text-neon me-3 p-3 rounded-circle">
                            <i class="fa-regular fa-envelope fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-1">E-mail</h5>
                            <p class="text-muted mb-0">contato@deskzap.com</p>
                            <a href="mailto:contato@deskzap.com" class="text-neon text-decoration-none stretched-link">
                                Enviar Mensagem
                            </a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center position-relative">
                        <div class="icon-square bg-darker text-neon me-3 p-0 rounded-circle overflow-hidden" style="width: 64px; height: 64px; border: 2px solid var(--primary-color);">
                            <img src="<?= BASE_URL ?>/images/atendente-chat.png" alt="Julia Deskzap" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                        <div class="ms-2">
                            <h5 class="text-white mb-1">Falar com a Julia</h5>
                            <p class="text-muted mb-0">Chat Online agora.</p>
                            <a href="#" onclick="toggleChat(); return false;" class="text-neon text-decoration-none stretched-link">
                                Abrir Chat
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Image Column -->
            <div class="col-lg-7 text-center">
                <div class="position-relative">
                    <div class="absolute-glow"></div>
                    <img src="<?= BASE_URL ?>/images/contato-ciborghi.png" alt="Atendente Virtual Deskzap" class="img-fluid rounded-4 shadow-neon position-relative" style="max-height: 600px;">
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    .bg-darker { background-color: rgba(0, 0, 0, 0.3); }
    .shadow-neon { box-shadow: 0 0 30px rgba(0, 255, 136, 0.15); }
    .border-glass { border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(255, 255, 255, 0.02); }
    .absolute-glow {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 80%;
        height: 80%;
        background: radial-gradient(circle, rgba(0, 255, 136, 0.2) 0%, rgba(0,0,0,0) 70%);
        z-index: 0;
        filter: blur(50px);
    }
</style>
