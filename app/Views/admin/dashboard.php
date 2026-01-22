<div class="container py-5 mt-5">
    <h1 class="mb-4">Painel <span class="text-neon">Administrativo</span></h1>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="tech-card h-100">
                <h3><i class="fa-solid fa-file-lines me-2"></i> Páginas</h3>
                <p>Gerencie o conteúdo das páginas do site, incluindo Termos e Privacidade.</p>
                <a href="<?= BASE_URL ?>/admin/pages" class="btn btn-neon mt-3">Gerenciar Páginas</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="tech-card h-100">
                <h3><i class="fa-solid fa-cogs me-2"></i> Configurações</h3>
                <p>Gerencie chat N8N, Webhooks e Contatos.</p>
                <a href="<?= BASE_URL ?>/admin/settings" class="btn btn-neon mt-3">Acessar Configurações</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="tech-card h-100">
                <h3><i class="fa-solid fa-user-shield me-2"></i> Segurança</h3>
                <p>Gerencie usuários e permissões (Em breve).</p>
                <a href="<?= BASE_URL ?>/logout" class="btn btn-outline-danger mt-3">Sair</a>
            </div>
        </div>
    </div>
</div>
