<div class="container py-5 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gerenciar <span class="text-neon">Páginas</span></h1>
        <a href="<?= BASE_URL ?>/admin" class="btn btn-outline-light">Voltar</a>
    </div>

    <div class="tech-card p-4">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-neon">ID</th>
                        <th class="text-neon">Título</th>
                        <th class="text-neon">Slug</th>
                        <th class="text-neon">Última Atualização</th>
                        <th class="text-neon text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pages as $page): ?>
                    <tr>
                        <td><?= $page['id'] ?></td>
                        <td><?= htmlspecialchars($page['title']) ?></td>
                        <td><span class="badge bg-secondary"><?= $page['slug'] ?></span></td>
                        <td><?= $page['updated_at'] ?></td>
                        <td class="text-end">
                            <a href="<?= BASE_URL ?>/admin/pages/edit?id=<?= $page['id'] ?>" class="btn btn-sm btn-neon">
                                <i class="fa-solid fa-edit"></i> Editar
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
