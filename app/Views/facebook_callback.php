<!-- Facebook Embedded Signup Section -->
<div id="tsparticles"></div>
<section class="py-5" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card bg-dark border-secondary shadow-lg">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold mb-2">Conectar WhatsApp</h2>
                            <p class="text-muted">Conecte sua conta do WhatsApp Business via Meta/Facebook para ativar a automação.</p>
                        </div>
                        
                        <div class="d-grid gap-3 mb-4">
                            <button onclick="launchWhatsAppSignup()" class="btn btn-primary btn-lg" style="background-color: #1877f2; border: none;">
                                <i class="fab fa-facebook me-2"></i> Iniciar com Facebook
                            </button>
                            
                            <div class="text-center text-muted small my-2">- OU -</div>
                            
                            <!-- Fallback Link Direto (Popup) -->
                             <button onclick="launchPopupSignup()" 
                               class="btn btn-success btn-lg"
                               style="background-color: #25D366; border: none;">
                                <i class="fab fa-whatsapp me-2"></i> Link Direto (Popup)
                            </button>
                        </div>
                        
                        <!-- Status Section (Restored & Styled) -->
                        <div id="status-container" class="mt-4 text-start">
                            

                            
                            <!-- SDK Response -->
                            <div class="mb-3">
                                <h6 class="text-neon mb-2"><i class="fab fa-facebook me-2"></i>SDK Response:</h6>
                                <pre id="sdk-response" class="d-block p-3 rounded bg-black border border-secondary text-light small" style="min-height: 60px; white-space: pre-wrap; word-wrap: break-word;">Aguardando login...</pre>
                            </div>
                            
                            <!-- Token Exchange (Backend) -->
                            <div class="mb-3">
                                <h6 class="text-neon mb-2"><i class="fas fa-key me-2"></i>Token Exchange (Backend):</h6>
                                <pre id="token-response" class="d-block p-3 rounded bg-black border border-secondary text-light small" style="min-height: 60px; white-space: pre-wrap; word-wrap: break-word;">Aguardando código...</pre>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Facebook SDK Script -->
<div id="fb-root"></div>
<script>
    window.fbAsyncInit = function() {
        FB.init({
            appId: '<?= $fb_app_id ?? '1328457051917921' ?>',
            autoLogAppEvents: true,
            xfbml: true,
            version: '<?= $fb_sdk_version ?? 'v24.0' ?>'
        });
        console.log("✅ Facebook SDK initialized");
    };
</script>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>

<!-- Logic Script (Fixed for SDK Compatibility) -->
<script>
    // Global State
    let sessionData = {
        phone_number_id: null,
        waba_id: null
    };

    /**
     * Listener para Mensagens do Popup (Session Info)
     * Baseado na documentação oficial e snippet do Glitch
     */
    window.addEventListener('message', (event) => {
        if (event.origin !== "https://www.facebook.com" && event.origin !== "https://web.facebook.com") return;
        
        try {
            const data = JSON.parse(event.data);
            
            if (data.type === 'WA_EMBEDDED_SIGNUP') {
                if (data.event === 'FINISH') {
                    const { phone_number_id, waba_id } = data.data;
                    console.log("✅ Session Info - Phone:", phone_number_id, "WABA:", waba_id);
                    
                    sessionData.phone_number_id = phone_number_id;
                    sessionData.waba_id = waba_id;
                } else if (data.event === 'CANCEL') {
                    console.warn("⚠️ Signup Cancelled at step:", data.data.current_step);
                } else if (data.event === 'ERROR') {
                    console.error("❌ Signup Error:", data.data.error_message);
                }
            }
            
            // Exibir raw data no console (elemento visual removido)
            // document.getElementById("session-info-response").textContent = JSON.stringify(data, null, 2);
            
        } catch (e) {
            console.log('Non JSON Response received:', event.data);
        }
    });

    /**
     * Callback do Login Facebook (NÃO PODE SER ASYNC DIRETO)
     */
    const fbLoginCallback = (response) => {
        // Exibir resposta bruta do SDK na tela
        document.getElementById("sdk-response").textContent = JSON.stringify(response, null, 2);

        if (response.authResponse) {
            const code = response.authResponse.code;
            console.log("🔑 Auth Code recebido:", code);
            
            // Call Backend Function (Async logic inside)
            exchangeCodeForToken(code);
        } else {
            console.log("⚠️ Login não completado ou cancelado.");
        }
    };

    /**
     * Função separada para lidar com a troca de token (Async)
     */
    async function exchangeCodeForToken(code) {
        const tokenDisplay = document.getElementById("token-response");
        if (tokenDisplay) tokenDisplay.textContent = "Processando troca de token no backend...";
        
        try {
            // Capture dynamic redirect URI (clean path, no query/hash) to match FB expectation
            const currentRedirectUri = window.location.origin + window.location.pathname;
            
            const exchangeResponse = await fetch('<?= BASE_URL ?>/facebook-token-exchange', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    code: code,
                    phone_number_id: sessionData.phone_number_id, // Pode ser null (backend fará fallback)
                    waba_id: sessionData.waba_id, // Pode ser null (backend fará fallback)
                    redirect_uri: currentRedirectUri // Envia a URI exata
                })
            });
            
            const tokenData = await exchangeResponse.json();
            console.log("Backend Response:", tokenData);
            
            // Exibir resposta do backend na tela
            if (tokenDisplay) tokenDisplay.textContent = JSON.stringify(tokenData, null, 2);
            
            if (tokenData.success) {
                if (tokenDisplay) tokenDisplay.style.borderColor = "#00ff88"; // Neon Green Border
                
                // --- NOVO: Preencher e exibir área de destaque do token ---
                const tokenInput = document.getElementById("access-token-input");
                const tokenArea = document.getElementById("token-highlight-area");
                if (tokenInput && tokenArea) {
                    tokenInput.value = tokenData.access_token;
                    tokenArea.style.display = "block";
                }
                // ---------------------------------------------------------
                
                // Opção de fallback visual removida junto com o session-info-response
                if (tokenData.fetched_automatically && !sessionData.waba_id) {
                     console.log("[FALLBACK INFO]", {
                            source: "Backend Graph API",
                            waba_id: tokenData.waba_id,
                            phone_number_id: tokenData.phone_number_id
                        });
                }
            } else {
                if (tokenDisplay) tokenDisplay.style.borderColor = "#ff0000"; // Red Border
            }
            
        } catch (error) {
            console.error("Erro na requisição:", error);
            tokenDisplay.textContent = "Erro de rede/servidor:\n" + error.message;
        }
    }

    /**
     * Copiar token para área de transferência
     */
    function copyToClipboard() {
        const copyText = document.getElementById("access-token-input");
        copyText.select();
        copyText.setSelectionRange(0, 99999); // Mobile
        navigator.clipboard.writeText(copyText.value).then(() => {
            alert("Token copiado!");
        });
    }

    /**
     * Launch Facebook Login Popup (CONTROLLED MANUAL FLOW)
     * Substitui o SDK FB.login para garantir controle total da redirect_uri
     */
    const launchWhatsAppSignup = () => {
        const width = 600;
        const height = 700;
        const left = (window.screen.width - width) / 2;
        const top = (window.screen.height - height) / 2;
        
        // Define explicitamente a URI para garantir match no backend
        const redirectUri = window.location.origin + window.location.pathname; // https://deskzap.com.br/public/redirect
        const appId = '<?= $fb_app_id ?? '1328457051917921' ?>';
        const configId = '<?= $fb_config_id ?? '1159592356257311' ?>';
        const version = '<?= $fb_sdk_version ?? 'v24.0' ?>';
        
        // Constrói a URL manualmente para evitar que o SDK use URLs internas dinâmicas
        // Endpoint OAuth padrão que suporta Embedded Signup via config_id
        const authUrl = `https://www.facebook.com/${version}/dialog/oauth?` +
            `client_id=${appId}` +
            `&redirect_uri=${encodeURIComponent(redirectUri)}` +
            `&response_type=code` + 
            `&config_id=${configId}` +
            `&display=popup` +
            `&extras=${encodeURIComponent(JSON.stringify({
                "featureType": "whatsapp_business_app_onboarding",
                "sessionInfoVersion": "3",
                "version": "v3",
                "features": [{"name": "marketing_messages_lite"}, {"name": "app_only_install"}]
            }))}`;
        
        console.log("🚀 Iniciando Login Manual com Redirect URI fixa:", redirectUri);
        
        // Abre o popup
        window.open(authUrl, 'WhatsAppSignup', `width=${width},height=${height},top=${top},left=${left}`);
    };

    /**
     * Inicialização: Verificar se voltamos do Facebook com um CODE na URL
     */
    document.addEventListener("DOMContentLoaded", async () => {
        const urlParams = new URLSearchParams(window.location.search);
        const code = urlParams.get('code');
        
        if (code) {
            console.log("🔄 Code detectado na URL (Retorno do Redirect):", code);
            
            // Limpa a URL visualmente (opcional, mas bom pra UX)
            // window.history.replaceState({}, document.title, window.location.pathname);
            
            // Atualiza UI para mostrar que estamos processando
            document.getElementById("sdk-response").textContent = "Código recebido via URL:\n" + code;
            
            // Inicia troca
            await exchangeCodeForToken(code);
        }
    });

    /**
     * Launch Popup Manually (Alternative Button) - Reuse logic
     */
    const launchPopupSignup = () => {
        launchWhatsAppSignup(); 
    };
</script>
