<!-- Hero Section -->
<section class="hero-section text-center text-lg-start">
    <div id="tsparticles"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1 class="display-3 fw-bold mb-4">Revolucione com <span class="text-neon">Automação</span></h1>
                <p class="lead mb-4 text-light">
                    Soluções inteligentes B2B para eliminar tarefas repetitivas, otimizar marketing e transformar seu atendimento. 
                    Potencialize seu negócio com a tecnologia Deskzap.
                </p>
                <div class="d-grid gap-3 d-sm-flex justify-content-lg-start justify-content-center">
                    <a href="#" class="btn btn-neon btn-lg px-5">Começar Agora</a>
                    <a href="#solucoes" class="btn btn-outline-light btn-lg px-5">Saiba Mais</a>
                </div>
            </div>
            <div class="col-lg-6 position-relative d-none d-lg-block">
                <!-- Placeholder for Robot Image - Using CSS class hero-robot defined in style.css -->
                <!-- Ideally pointing to a real image if available or using a generated placeholder -->
                <div class="hero-robot">
                     <img src="<?= BASE_URL ?>/images/robot.png" alt="Robot AI" class="img-fluid floating-anim">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="solucoes" class="py-5">
    <div class="container">
        <div class="row mb-5 text-center">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-3">Nossas <span class="text-neon">Soluções</span></h2>
                <p class="text-muted">Ferramentas poderosas para cada etapa do seu processo.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="tech-card h-100">
                    <div class="display-4 text-neon mb-3"><i class="fa-solid fa-robot"></i></div>
                    <h4>Automação com N8N</h4>
                    <p class="text-muted small">Fluxos de trabalho complexos simplificados. Integre seus apps favoritos e deixe os robôs trabalharem por você.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tech-card h-100">
                    <div class="display-4 text-neon mb-3"><i class="fa-solid fa-chart-line"></i></div>
                    <h4>Marketing B2B</h4>
                    <p class="text-muted small">Estratégias de alcance e conversão automatizadas para escalar suas vendas B2B com eficiência.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tech-card h-100">
                    <div class="display-4 text-neon mb-3"><i class="fa-solid fa-headset"></i></div>
                    <h4>Atendimento Inteligente</h4>
                    <p class="text-muted small">Chatbots e SAC automatizado 24/7 para garantir que nenhum cliente fique sem resposta.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .floating-anim {
        animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
</style>
