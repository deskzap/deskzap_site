<div class="container py-5 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Página: <span class="text-neon"><?= htmlspecialchars($page['title']) ?></span></h1>
        <a href="<?= BASE_URL ?>/admin/pages" class="btn btn-outline-light">Voltar</a>
    </div>

    <div class="tech-card p-5">
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success mb-4">Página atualizada com sucesso!</div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/admin/pages/update" method="POST">
            <input type="hidden" name="id" value="<?= $page['id'] ?>">
            
            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="title" class="form-control bg-dark text-light border-secondary" value="<?= htmlspecialchars($page['title']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Meta Descrição (SEO)</label>
                <input type="text" name="meta_description" class="form-control bg-dark text-light border-secondary" value="<?= htmlspecialchars($page['meta_description']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Conteúdo (HTML)</label>
                <textarea name="content" class="form-control bg-dark text-light border-secondary" rows="15" required><?= htmlspecialchars($page['content']) ?></textarea>
                <div class="form-text text-muted">Você pode usar tags HTML para formatar o conteúdo (h1, p, ul, strong, etc).</div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-neon px-5">Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>
