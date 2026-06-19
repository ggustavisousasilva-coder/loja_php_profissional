<?php
// setup.php - Assistente de Configuração do Bot
session_start();

$config_file = __DIR__ . '/config.php';
$config_existe = file_exists($config_file);

// Se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $access_token = $_POST['access_token'] ?? '';
    $page_id = $_POST['page_id'] ?? '';
    $instagram_handle = $_POST['instagram_handle'] ?? '';
    $whatsapp_numero = $_POST['whatsapp_numero'] ?? '';
    $pix_chave = $_POST['pix_chave'] ?? '';
    
    // Validação básica
    if (!empty($access_token) && !empty($page_id)) {
        $config_content = "<?php\n";
        $config_content .= "// Configurações do Bot Instagram\n";
        $config_content .= "// Gerado automaticamente - NÃO EDITE MANUALMENTE\n\n";
        $config_content .= "define('INSTAGRAM_ACCESS_TOKEN', '" . addslashes($access_token) . "');\n";
        $config_content .= "define('INSTAGRAM_PAGE_ID', '" . addslashes($page_id) . "');\n";
        $config_content .= "define('INSTAGRAM_HANDLE', '" . addslashes($instagram_handle) . "');\n";
        $config_content .= "define('WHATSAPP_NUMERO', '" . addslashes($whatsapp_numero) . "');\n";
        $config_content .= "define('PIX_CHAVE', '" . addslashes($pix_chave) . "');\n";
        $config_content .= "define('BOT_ATIVO', true);\n";
        $config_content .= "?>";
        
        file_put_contents($config_file, $config_content);
        $_SESSION['setup_completo'] = true;
        $_SESSION['mensagem_sucesso'] = true;
        header('Location: setup.php?sucesso=1');
        exit;
    }
}

$sucesso = isset($_GET['sucesso']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Bot Instagram - Configuração Fácil</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .setup-container {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .setup-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .setup-header h1 {
            margin: 0;
            font-size: 32px;
            color: white;
        }

        .setup-header p {
            margin: 10px 0 0 0;
            opacity: 0.95;
            font-size: 14px;
        }

        .setup-content {
            padding: 40px;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }

        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e0e0e0;
            z-index: 0;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .step-number {
            width: 40px;
            height: 40px;
            background: #e0e0e0;
            color: #666;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            font-size: 18px;
        }

        .step.ativo .step-number {
            background: #667eea;
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .step.completo .step-number {
            background: #4caf50;
            color: white;
        }

        .step-label {
            font-size: 12px;
            color: #666;
            font-weight: bold;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section h3 {
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.2);
        }

        .help-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            padding: 10px;
            background: #f5f5f5;
            border-left: 3px solid #667eea;
            border-radius: 3px;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .warning-message {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #ffeeba;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            flex: 1;
            transition: transform 0.2s;
        }

        .btn-submit:hover {
            transform: scale(1.02);
        }

        .btn-skip {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-skip:hover {
            background: #667eea;
            color: white;
        }

        .tutorial-link {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            margin-top: 10px;
            border: 1px solid #1976d2;
        }

        .tutorial-link:hover {
            background: #1976d2;
            color: white;
        }

        .accordion {
            background: #f5f5f5;
            border-radius: 8px;
            margin: 15px 0;
        }

        .accordion-header {
            padding: 15px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
            color: #333;
        }

        .accordion-header:hover {
            background: #e0e0e0;
        }

        .accordion-content {
            display: none;
            padding: 15px;
            background: white;
            border-top: 1px solid #e0e0e0;
        }

        .accordion-content.ativo {
            display: block;
        }

        .step-indicator.completo::before {
            background: #4caf50;
        }

        .progress-bar {
            width: 100%;
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            margin: 20px 0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            width: 0%;
            transition: width 0.3s;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <h1>🚀 Setup Bot Instagram</h1>
            <p>Configure seu bot em 3 passos simples</p>
        </div>

        <div class="setup-content">
            <?php if($sucesso): ?>
                <div class="success-message">
                    ✅ <strong>Parabéns!</strong> Bot configurado com sucesso!<br>
                    <a href="dashboard_bot.php" style="color: #155724; text-decoration: underline;">Acesse o Dashboard →</a>
                </div>
            <?php endif; ?>

            <div class="progress-bar">
                <div class="progress-fill" style="width: 33%;"></div>
            </div>

            <form method="POST">
                <!-- PASSO 1: CREDENCIAIS DO FACEBOOK -->
                <div class="form-section">
                    <h3>📱 Passo 1: Credenciais Facebook</h3>
                    
                    <div class="warning-message">
                        ⚠️ Você precisa de uma conta no <strong>Facebook Developer</strong> para criar o bot
                    </div>

                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            📖 Como obter Access Token e Page ID?
                            <span>▼</span>
                        </div>
                        <div class="accordion-content">
                            <ol>
                                <li>Acesse <strong>developers.facebook.com</strong></li>
                                <li>Clique em "Meus Apps"</li>
                                <li>Crie um novo app Meta (escolha "Gerenciador de negócios")</li>
                                <li>Adicione o produto "Messenger"</li>
                                <li>Em "Configurações" → "Chaves da API" → copie o <strong>Access Token</strong></li>
                                <li>Em "Configurações" → "Informações Básicas" → copie o <strong>Page ID</strong></li>
                                <li>Volte aqui e cole as informações abaixo</li>
                            </ol>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="access_token">🔑 Access Token:</label>
                        <input 
                            type="password" 
                            id="access_token" 
                            name="access_token" 
                            placeholder="EAAxxxxxxxxxx..."
                            <?php echo $config_existe ? 'value="●●●●●●●●●●●●"' : ''; ?>
                            required
                        >
                        <div class="help-text">
                            Cole aqui o Access Token do seu app Meta. Mantenha seguro!
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="page_id">📄 Page ID:</label>
                        <input 
                            type="text" 
                            id="page_id" 
                            name="page_id" 
                            placeholder="1234567890"
                            <?php echo $config_existe ? 'value="●●●●●●●●●●"' : ''; ?>
                            required
                        >
                        <div class="help-text">
                            ID da sua página Meta/Instagram. Número com 10 dígitos.
                        </div>
                    </div>
                </div>

                <!-- PASSO 2: INSTAGRAM -->
                <div class="form-section">
                    <h3>📸 Passo 2: Instagram</h3>

                    <div class="form-group">
                        <label for="instagram_handle">👤 Seu @Instagram:</label>
                        <input 
                            type="text" 
                            id="instagram_handle" 
                            name="instagram_handle" 
                            placeholder="@importados.prime.br"
                            value="<?php echo isset($_POST['instagram_handle']) ? htmlspecialchars($_POST['instagram_handle']) : ''; ?>"
                        >
                        <div class="help-text">
                            Seu nome de usuário do Instagram (com @)
                        </div>
                    </div>
                </div>

                <!-- PASSO 3: CONTATOS -->
                <div class="form-section">
                    <h3>💬 Passo 3: Informações de Contato</h3>

                    <div class="form-group">
                        <label for="whatsapp_numero">📱 WhatsApp (com +55):</label>
                        <input 
                            type="tel" 
                            id="whatsapp_numero" 
                            name="whatsapp_numero" 
                            placeholder="+5511999999999"
                            value="<?php echo isset($_POST['whatsapp_numero']) ? htmlspecialchars($_POST['whatsapp_numero']) : ''; ?>"
                        >
                        <div class="help-text">
                            Seu número WhatsApp com código do país (+55)
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="pix_chave">💜 Chave PIX:</label>
                        <input 
                            type="text" 
                            id="pix_chave" 
                            name="pix_chave" 
                            placeholder="email@exemplo.com ou CPF ou telefone"
                            value="<?php echo isset($_POST['pix_chave']) ? htmlspecialchars($_POST['pix_chave']) : ''; ?>"
                        >
                        <div class="help-text">
                            Pode ser: email, CPF, telefone ou chave aleatória
                        </div>
                    </div>
                </div>

                <!-- BOTÕES -->
                <div class="button-group">
                    <button type="submit" class="btn-submit">✅ Salvar Configurações</button>
                </div>

                <div style="text-align: center; margin-top: 20px;">
                    <a href="index.php" class="btn-skip">← Voltar ao Início</a>
                </div>
            </form>

            <?php if(!$sucesso && $config_existe): ?>
                <div style="text-align: center; margin-top: 30px; padding-top: 30px; border-top: 2px solid #e0e0e0;">
                    <p style="color: #666; margin-bottom: 15px;">✅ Bot já está configurado!</p>
                    <a href="dashboard_bot.php" class="tutorial-link">📊 Ir para Dashboard →</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function toggleAccordion(header) {
            const content = header.nextElementSibling;
            const isActive = content.classList.contains('ativo');
            
            // Fecha todos os accordion abertos
            document.querySelectorAll('.accordion-content.ativo').forEach(el => {
                if (el !== content) {
                    el.classList.remove('ativo');
                }
            });
            
            // Abre/fecha o clicado
            content.classList.toggle('ativo', !isActive);
        }
    </script>
</body>
</html>
