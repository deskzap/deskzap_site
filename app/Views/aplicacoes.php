<?php
// Aplicacoes View
?>

<!-- Header -->
<section class="py-5 text-center bg-darker" style="padding-top: 120px !important;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Nossas <span class="text-neon">Aplicações</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 700px;">
            Softwares próprios, módulos avançados e componentes de automação desenvolvidos pela Deskzap.
        </p>
    </div>
</section>

<!-- Section 1: Aplicações (Sistemas) -->
<section class="py-5">
    <div class="container">
        <h2 class="mb-5 border-start border-4 border-success ps-3"><span class="text-neon">01.</span> Aplicações & Sistemas</h2>
        
        <!-- Baixa de Comissões -->
        <div class="card bg-dark border-glass shadow-neon mb-5">
            <div class="card-body p-0">
                <div class="row g-0">
                    <div class="col-lg-6 p-5 d-flex flex-column justify-content-center">
                        <h3 class="mb-3 text-white">Sistema de Gestão de Comissões (Saúde)</h3>
                        <span class="badge bg-secondary w-auto align-self-start mb-3">Módulo PerfexCRM</span>
                        <p class="text-muted mb-4">
                            Uma solução completa para corretoras de planos de saúde, focada em resolver o caos financeiro da reconciliação de comissões.
                        </p>
                        <ul class="text-muted small list-unstyled mb-4">
                            <li class="mb-2"><i class="fa-solid fa-file-invoice-dollar text-neon me-2"></i> <strong>Importação Inteligente:</strong> Lê extratos PDF/Excel das operadoras.</li>
                            <li class="mb-2"><i class="fa-solid fa-scale-balanced text-neon me-2"></i> <strong>Conciliação Automática:</strong> Cruza dados com o CRM e identifica divergências de centavos.</li>
                            <li class="mb-2"><i class="fa-solid fa-users text-neon me-2"></i> <strong>Repasse de Vendedores:</strong> Calcula automaticamente a comissão da força de vendas.</li>
                        </ul>
                        <a href="#" class="btn btn-neon w-auto align-self-start">Conhecer Detalhes</a>
                    </div>
                    <div class="col-lg-6 bg-black d-flex align-items-center justify-content-center border-start border-glass p-0">
                        <!-- Placeholder Youtube -->
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/VIDEO_ID_HERE" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Section 2: Módulos & Plugins -->
<section class="py-5 bg-darker">
    <div class="container">
        <h2 class="mb-5 border-start border-4 border-success ps-3"><span class="text-neon">02.</span> Módulos, Plugins & Nodes</h2>
        
        <div class="row g-4">
            
            <!-- Subflux Node -->
            <div class="col-lg-6">
                <div class="card h-100 bg-dark border-glass hover-lift">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h4 class="card-title text-white mb-1">Deskzap Subflux V2</h4>
                                <span class="badge border border-success text-success bg-transparent">N8N Community Node</span>
                            </div>
                            <i class="fa-solid fa-diagram-project text-neon display-6"></i>
                        </div>
                        <p class="text-muted mb-4">
                            Sistema de subworkflows inline para n8n, 100% nativo via HTTP. Permite criar subfluxos lógicos dentro do mesmo workflow, ideal para AI Agents ou organização de lógicas complexas.
                        </p>
                        <div class="d-flex text-white small gap-3">
                            <span><i class="fa-brands fa-npm me-1"></i> @deskzap/n8n-nodes-subflux-v2</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buffer Node -->
            <div class="col-lg-6">
                <div class="card h-100 bg-dark border-glass hover-lift">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h4 class="card-title text-white mb-1">Deskzap Buffer</h4>
                                <span class="badge border border-success text-success bg-transparent">N8N Community Node</span>
                            </div>
                            <i class="fa-solid fa-hourglass-half text-neon display-6"></i>
                        </div>
                        <p class="text-muted mb-4">
                            Node de buffer inteligente (Debounce) com suporte a Redis. Acumula mensagens de chat (WhatsApp/Telegram) e processa em lote após silêncio, otimizando o envio para LLMs.
                        </p>
                        <div class="d-flex text-white small gap-3">
                            <span><i class="fa-brands fa-npm me-1"></i> n8n-nodes-deskzap-buffer</span>
                        </div>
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
        box-shadow: 0 0 20px rgba(0, 255, 136, 0.1);
    }
    .border-glass {
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.02);
    }
    .hover-lift {
        transition: transform 0.3s ease, border-color 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        border-color: var(--primary-color);
        background: rgba(255, 255, 255, 0.05);
    }
</style>
