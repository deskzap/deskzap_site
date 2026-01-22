<?php
// Sobre View
?>

<!-- Hero Sobre -->
<section class="hero-section py-5 d-flex align-items-center" style="min-height: 400px; padding-top: 120px !important; background: linear-gradient(rgba(10,10,10,0.8), rgba(10,10,10,0.9)), url('<?= BASE_URL ?>/images/sobre-office.png'); background-size: cover; background-position: center;">
    <div class="container text-center">
        <h1 class="display-3 fw-bold mb-4">Nossa Essência é <span class="text-neon">Inovar</span></h1>
        <p class="lead text-light mx-auto" style="max-width: 800px;">
            Somos uma empresa de tecnologia moderna, focada em transformar a complexidade do mundo digital em soluções de IA e Desenvolvimento simples e poderosas.
        </p>
    </div>
</section>

<!-- Quem Somos -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="tech-card p-5">
                    <h2 class="mb-4 text-center">Sobre a <span class="text-neon">Deskzap</span></h2>
                    <p class="text-muted mb-4 lead text-center">
                        Nascemos da necessidade de ir além do convencional.
                    </p>
                    <p class="text-muted">
                        A Deskzap Automações não é apenas uma empresa de desenvolvimento; somos arquitetos digitais especializados em Inteligência Artificial e Automação de Processos. Nosso core business gira em torno de entender a dor do cliente empresarial e curá-la com tecnologia.
                    </p>
                    <p class="text-muted">
                        Trabalhamos incansavelmente no desenvolvimento de aplicações web, integração de CRMs e ERPs, e na criação de ecossistemas de atendimento onde humanos e agentes de IA colaboram harmoniosamente. Nossa expertise em N8N e LLMs nos permite criar fluxos de trabalho que parecem mágica, mas são pura engenharia de software avançada.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Missão, Visão, Valores -->
<section class="py-5 bg-darker">
    <div class="container">
        <div class="row g-4 text-center">
            
            <div class="col-md-4">
                <div class="h-100 p-4 border-glass rounded-4 hover-lift">
                    <div class="display-5 text-neon mb-3"><i class="fa-solid fa-rocket"></i></div>
                    <h3 class="h4 mb-3">Missão</h3>
                    <p class="text-muted small">
                        Democratizar o acesso a automações de elite e inteligência artificial para empresas de todos os portes, eliminando tarefas repetitivas e liberando o potencial humano para a criatividade e decisão estratégica.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="h-100 p-4 border-glass rounded-4 hover-lift">
                    <div class="display-5 text-neon mb-3"><i class="fa-solid fa-eye"></i></div>
                    <h3 class="h4 mb-3">Visão</h3>
                    <p class="text-muted small">
                        Ser a referência nacional em integração de IAs generativas e processos empresariais até 2028, reconhecida pela capacidade de criar agentes que não apenas atendem, mas encantam e resolvem.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="h-100 p-4 border-glass rounded-4 hover-lift">
                    <div class="display-5 text-neon mb-3"><i class="fa-solid fa-gem"></i></div>
                    <h3 class="h4 mb-3">Valores</h3>
                    <ul class="text-muted small list-unstyled text-start mx-auto" style="max-width: 250px;">
                        <li class="mb-2"><i class="fa-solid fa-check text-neon me-2"></i> Inovação Contínua</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-neon me-2"></i> Transparência Radical</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-neon me-2"></i> Excelência Técnica</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-neon me-2"></i> Foco no Resultado</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    .bg-darker {
        background-color: rgba(0, 0, 0, 0.3);
    }
    .border-glass {
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.02);
    }
    .hover-lift {
        transition: transform 0.3s ease, border-color 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-10px);
        border-color: var(--primary-color);
    }
</style>
