<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="mb-4 text-neon"><?= htmlspecialchars($title) ?></h1>
            <div class="tech-card p-5">
                <?= $page_content ?>
                
                <p class="text-muted mt-4">Última atualização: <?= date('d/m/Y') ?></p>
            </div>
        </div>
    </div>
</div>
