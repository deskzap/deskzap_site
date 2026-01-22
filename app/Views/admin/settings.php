<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="text-neon mb-4">Configurações do Sistema</h2>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success border-glass text-white bg-transparent">Configurações salvas com sucesso!</div>
            <?php endif; ?>

            <div class="card bg-dark border-glass">
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>/admin/settings/update" method="POST">
                        
                        <!-- Chat N8N -->
                        <h4 class="text-white mb-3 text-neon"><i class="fa-solid fa-robot me-2"></i> Chatbot I.A. (N8N)</h4>
                        
                        <div class="mb-4 form-check form-switch">
                            <!-- Helper para garantir envio de 0 se desmarcado -->
                            <input class="form-check-input" type="checkbox" id="chat_enabled" name="chat_enabled" value="1" <?= ($settings['chat_enabled'] ?? '0') == '1' ? 'checked' : '' ?>>
                            <label class="form-check-label text-white" for="chat_enabled">Habilitar Widget de Chat no Site</label>
                            <div class="form-text text-muted">Se desativado, o ícone do chat não aparecerá para os visitantes.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white">N8N Webhook URL (POST)</label>
                            <input type="url" name="chat_webhook" class="form-control bg-black text-white border-secondary" 
                                   placeholder="https://n8n.seu-servidor.com/webhook/..." 
                                   value="<?= htmlspecialchars($settings['chat_webhook'] ?? '') ?>">
                            <div class="form-text text-muted">A URL do workflow que processará as mensagens. Deve esperar um JSON <code>{ "message": "...", "sessionId": "..." }</code> e retornar <code>{ "reply": "..." }</code>.</div>
                        </div>

                        <hr class="border-secondary my-4">

                        <!-- Contacts -->
                        <h4 class="text-white mb-3 text-neon"><i class="fa-brands fa-whatsapp me-2"></i> Contatos</h4>

                        <div class="mb-4">
                            <label class="form-label text-white">Número WhatsApp (Padrão)</label>
                            <input type="text" name="whatsapp_number" class="form-control bg-black text-white border-secondary" 
                                   placeholder="552799..." 
                                   value="<?= htmlspecialchars($settings['whatsapp_number'] ?? '27997604184') ?>">
                        </div>

                        <button type="submit" class="btn btn-neon w-100">Salvar Configurações</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
