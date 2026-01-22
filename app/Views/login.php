<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="col-md-5 col-lg-4">
        <div class="tech-card p-4">
            <h3 class="text-center mb-4">Admin <span class="text-neon">Login</span></h3>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger py-2"><?= $error ?></div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/login" method="POST">
                <div class="mb-3">
                    <label class="form-label">Usuário</label>
                    <input type="text" name="username" class="form-control bg-dark text-light border-secondary" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="password" class="form-control bg-dark text-light border-secondary" required>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-neon">Entrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
