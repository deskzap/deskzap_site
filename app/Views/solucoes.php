<?php
// Solucoes View
?>

<!-- Header Section -->
<section class="py-5 text-center bg-darker" style="padding-top: 120px !important;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Nossas <span class="text-neon">Soluções</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 700px;">
            Desenvolvimento de aplicações, soluções inteligentes e automações baseadas em IA para transformar o seu negócio.
        </p>
    </div>
</section>

<!-- Section 1: Desenvolvimento & IA -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="<?= BASE_URL ?>/images/solucoes-dev.png" alt="Desenvolvimento e IA" class="img-fluid rounded-4 shadow-neon border-glass">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="mb-4"><span class="text-neon">01.</span> Desenvolvimento & IA</h2>
                <p class="text-muted mb-4">
                    Especialistas em criar o futuro. Utilizamos tecnologias de ponta para construir sistemas robustos e agentes inteligentes que operam 24/7.
                </p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <h5 class="text-white mb-2"><i class="fa-solid fa-code text-neon me-2"></i> Tecnologias</h5>
                        <ul class="text-muted small list-unstyled">
                            <li>PHP, Python, JavaScript, Go</li>
                            <li>Laravel, React, Vue, Next.js</li>
                            <li>Arquitetura MVC & Microsserviços</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="text-white mb-2"><i class="fa-solid fa-brain text-neon me-2"></i> Inteligência Artificial</h5>
                        <ul class="text-muted small list-unstyled">
                            <li>Automação Avançada com N8N</li>
                            <li>Integração com LLMs (OpenAI/Anthropic)</li>
                            <li>Agentes Humanizados 24/7</li>
                        </ul>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="badge border border-success text-success me-2 bg-transparent">ERP & CRM</span>
                    <span class="badge border border-success text-success me-2 bg-transparent">Gestão Contábil</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section N8N: Orquestração & Agentes -->
<section class="py-5 bg-darker">
    <div class="container">
        <div class="row align-items-center flex-lg-row-reverse">
            <div class="col-lg-6 mb-4 mb-lg-0 text-center">
                <img src="<?= BASE_URL ?>/images/n8n-agent-flow.png" alt="Fluxo de Atendimento N8N" class="img-fluid rounded-4 shadow-neon border-glass">
            </div>
            <div class="col-lg-6 pe-lg-5">
                <h2 class="mb-4"><span class="text-neon">N8N</span> & Agentes Inteligentes</h2>
                <h5 class="text-white mb-3">Orquestração de Fluxos Complexos</h5>
                <p class="text-muted mb-4 lead">
                    Não apenas conectamos ferramentas, criamos <strong>cérebros digitais</strong> para sua empresa.
                </p>
                <p class="text-muted mb-4">
                    Nossa especialidade em N8N permite desenhar fluxos de atendimento que parecem mágica. Integramos seu banco de dados, ChatGPT (ou Claude/Llama), e WhatsApp para criar agentes que:
                </p>
                
                <ul class="text-muted small list-unstyled">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="fa-solid fa-robot text-neon mt-1 me-3"></i>
                        <div>
                            <strong class="text-white">Entendem o Contexto:</strong>
                            <br>Lembram de conversas passadas e consultam seu ERP em tempo real.
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="fa-solid fa-network-wired text-neon mt-1 me-3"></i>
                        <div>
                            <strong class="text-white">Executam Ações:</strong>
                            <br>Agendam reuniões, emitem boletos e atualizam o CRM sem intervenção humana.
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="fa-solid fa-microchip text-neon mt-1 me-3"></i>
                        <div>
                            <strong class="text-white">Nodes Personalizados:</strong>
                            <br>Desenvolvemos componentes exclusivos para o N8N para conectar sistemas legados ou específicos do seu negócio.
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Marketing & Comunicação -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="<?= BASE_URL ?>/images/solucoes-mkt.png" alt="Marketing e WhatsApp" class="img-fluid rounded-4 shadow-neon border-glass">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="mb-4"><span class="text-neon">02.</span> Marketing & Conexão</h2>
                <p class="text-muted mb-4">
                    Estratégias multicanal para escalar vendas. Conecte-se com seus clientes onde eles estão, com automação inteligente e alcance massivo.
                </p>
                
                <h5 class="text-white mt-4 mb-3"><i class="fa-brands fa-whatsapp text-neon me-2"></i> Ecossistema WhatsApp</h5>
                <p class="text-muted small">
                    Implementamos soluções completas de WhatsApp Business com <strong>Coexistência</strong> e <strong>Envio em Massa</strong>, utilizando tanto a API Oficial da Meta quanto integrações flexíveis via Evolution API e Wuzapi API.
                </p>

                <h5 class="text-white mt-4 mb-3"><i class="fa-solid fa-bullhorn text-neon me-2"></i> Tráfego Pago</h5>
                <ul class="text-muted small list-unstyled">
                    <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> Campanhas de Alta Performance (Meta & Google Ads)</li>
                    <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> Remarketing Inteligente</li>
                    <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> Análise de Dados e ROI</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Design, Vídeo e Plugins -->
<section class="py-5 bg-darker">
    <div class="container">
        <div class="row align-items-center flex-lg-row-reverse">
            <div class="col-lg-6 mb-4 mb-lg-0 text-center">
                <img src="<?= BASE_URL ?>/images/solucoes-design.png" alt="Design e Criatividade" class="img-fluid rounded-4 shadow-neon border-glass">
            </div>
            <div class="col-lg-6 pe-lg-5">
                <h2 class="mb-4"><span class="text-neon">03.</span> Criatividade & Customização</h2>
                <p class="text-muted mb-4">
                    A união perfeita entre estética e funcionalidade. Usamos IA Generativa para criar identidade visual e vídeos impactantes.
                </p>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="display-6 text-neon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="text-white">Design com IA</h5>
                        <p class="text-muted small mb-0">Criação de artes para publicidade e vídeos de campanha gerados e editados com Inteligência Artificial para máxima conversão.</p>
                    </div>
                </div>

                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <div class="display-6 text-neon"><i class="fa-solid fa-puzzle-piece"></i></div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="text-white">Extensões & Plugins</h5>
                        <p class="text-muted small mb-0">Desenvolvimento de Plugins sob medida para CRMs e WordPress.<br><strong>Criação de Nodes personalizados para N8N.</strong></p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
    .bg-darker {
        background-color: rgba(0, 0, 0, 0.3);
    }
    .shadow-neon {
        box-shadow: 0 0 20px rgba(0, 255, 136, 0.15);
    }
    .border-glass {
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
</style>
