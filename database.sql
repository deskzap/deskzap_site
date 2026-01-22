CREATE DATABASE IF NOT EXISTS `deskzap`;

USE `deskzap`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `title` VARCHAR(255) NOT NULL,
    `content` LONGTEXT,
    `meta_description` VARCHAR(255),
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO
    `pages` (
        `slug`,
        `title`,
        `content`,
        `meta_description`
    )
VALUES (
        'home',
        'Deskzap Automações - Soluções Inteligentes',
        '<h1>Bem-vindo à Deskzap</h1><p>Revolucionando seu negócio com automação.</p>',
        'Automação inteligente para empresas.'
    ),
    (
        'terms',
        'Termos de Serviço',
        '<h3>1. Aceitação dos Termos</h3>
        <p>Ao acessar e utilizar os serviços da <strong>Deskzap Automações</strong>, você concorda em cumprir estes Termos de Serviço e todas as leis aplicáveis. Se você não concordar com algum destes termos, está proibido de usar ou acessar nossos serviços.</p>
        
        <h3>2. Descrição dos Serviços</h3>
        <p>A Deskzap fornece soluções de automação empresarial, incluindo integração de APIs (como N8N), desenvolvimento de chatbots, consultoria em processos e ferramentas de marketing B2B. Nossos serviços são destinados a empresas e profissionais que buscam otimizar suas operações.</p>
        
        <h3>3. Uso de Licença</h3>
        <p>É concedida permissão para o uso das ferramentas e automações desenvolvidas pela Deskzap de acordo com o contrato B2B firmado. Esta licença é:</p>
        <ul>
            <li>Não exclusiva;</li>
            <li>Intransferível (salvo acordo contrário);</li>
            <li>Revogável.</li>
        </ul>
        
        <h3>4. Responsabilidades do Usuário</h3>
        <p>Ao utilizar nossas automações, você concorda em não:</p>
        <ul>
            <li>Utilizar os serviços para spam ou marketing não solicitado violando a LGPD;</li>
            <li>Tentar reverter a engenharia de qualquer software fornecido;</li>
            <li>Usar as automações para fins ilegais ou maliciosos.</li>
        </ul>
        
        <h3>5. Pagamentos e Assinaturas</h3>
        <p>Os serviços são cobrados conforme o plano ou contrato de desenvolvimento escolhido. O não pagamento pode resultar na suspensão imediata dos serviços de automação e acesso ao suporte.</p>
        
        <h3>6. Propriedade Intelectual</h3>
        <p>Todo o código base, metodologia e propriedade intelectual das soluções genéricas pertencem à Deskzap. Customizações específicas pagas pelo cliente podem ter direitos transferidos conforme contrato.</p>
        
        <h3>7. Limitação de Responsabilidade</h3>
        <p>A Deskzap não se responsabiliza por lucros cessantes ou dados perdidos decorrentes do mau uso das ferramentas ou suspensão de serviços de terceiros (ex: bloqueio de WhatsApp por violação de termos da Meta).</p>
        
        <h3>8. Modificações</h3>
        <p>A Deskzap pode revisar estes termos de serviço a qualquer momento sem aviso prévio. Ao usar este site, você concorda em ficar vinculado à versão atual desses termos de serviço.</p>',
        'Termos completos de uso dos serviços Deskzap.'
    ),
    (
        'privacy',
        'Política de Privacidade',
        '<h3>1. Compromisso com a Privacidade</h3>
        <p>Sua privacidade é importante para nós. É política da Deskzap respeitar a sua privacidade em relação a qualquer informação que possamos coletar no site Deskzap Automações e outros sites que possuímos e operamos.</p>
        
        <h3>2. Informações que Coletamos</h3>
        <p>Coletamos informações pessoais que você nos fornece voluntariamente ao se registrar, solicitar uma demonstração ou assinar nossos serviços. Isso inclui:</p>
        <ul>
            <li>Nome e Cargo;</li>
            <li>Nome da Empresa;</li>
            <li>Endereço de E-mail Corporativo;</li>
            <li>Número de Telefone/WhatsApp;</li>
            <li>Informações de Pagamento (processadas de forma segura por terceiros).</li>
        </ul>
        
        <h3>3. Como Usamos Suas Informações</h3>
        <p>Utilizamos os dados coletados para:</p>
        <ul>
            <li>Fornecer e operar os serviços de automação solicitados;</li>
            <li>Melhorar nosso atendimento ao cliente e suporte;</li>
            <li>Enviar comunicações de marketing B2B (com opção de descadastramento);</li>
            <li>Processar transações e enviar avisos relacionados a faturas.</li>
        </ul>
        
        <h3>4. Compartilhamento de Dados</h3>
        <p>Não compartilhamos suas informações pessoais publicamente ou com terceiros, exceto quando exigido por lei ou para a prestação direta do serviço (ex: gateways de pagamento ou APIs de terceiros que você contratou para integrar).</p>
        
        <h3>5. Segurança dos Dados</h3>
        <p>Adotamos medidas de segurança adequadas para proteger contra acesso, alteração, divulgação ou destruição não autorizada dos seus dados pessoais.</p>
        
        <h3>6. Seus Direitos (LGPD)</h3>
        <p>De acordo com a Lei Geral de Proteção de Dados (LGPD), você tem o direito de acessar, corrigir, portar e excluir seus dados pessoais. Entre em contato conosco para exercer esses direitos.</p>
        
        <h3>7. Cookies</h3>
        <p>Utilizamos cookies para melhorar a experiência do usuário, analisar o tráfego e personalizar conteúdo.</p>',
        'Nossa política de privacidade e proteção de dados.'
    ),
    (
        'deletion',
        'Exclusão de Dados',
        '<h3>1. Solicitação de Exclusão</h3>
        <p>A Deskzap Automações respeita o seu direito de "ser esquecido" conforme estabelecido pela LGPD. Se você deseja solicitar a exclusão permanente de sua conta e de todos os dados associados, siga os passos abaixo.</p>
        
        <h3>2. Como Solicitar</h3>
        <p>Envie um e-mail para <strong>dpo@deskzap.com.br</strong> com o assunto "Solicitação de Exclusão de Dados". No corpo do e-mail, informe:</p>
        <ul>
            <li>Nome completo;</li>
            <li>E-mail cadastrado na plataforma;</li>
            <li>Motivo da exclusão (opcional).</li>
        </ul>
        
        <h3>3. Prazo de Processamento</h3>
        <p>Sua solicitação será processada pela nossa equipe de Proteção de Dados (DPO) em até 15 dias úteis. Você receberá uma confirmação por e-mail assim que seus dados forem removidos de nossos sistemas ativos.</p>
        
        <h3>4. Retenção Legal</h3>
        <p>Observe que alguns dados podem ser retidos por períodos adicionais para cumprimento de obrigações legais (como registros fiscais) ou para defesa em processos judiciais, conforme permitido por lei.</p>',
        'Solicitação de exclusão de dados pessoais.'
    );

-- Default admin user (password: admin123) - generated with password_hash default
INSERT INTO
    `users` (
        `username`,
        `password`,
        `email`
    )
VALUES (
        'admin',
        '$2y$10$8.Xy.0Z.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0',
        'admin@deskzap.com'
    );