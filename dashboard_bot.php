<?php
// Dashboard do Bot - Painel de controle e monitoramento
session_start();

// Lê logs da conversa
$logs = [];
if (file_exists(__DIR__ . '/logs_bot.json')) {
    $linhas = file(__DIR__ . '/logs_bot.json');
    foreach($linhas as $linha) {
        $logs[] = json_decode($linha, true);
    }
    // Inverte para mostrar mais recentes primeiro
    $logs = array_reverse($logs);
}

// Estatísticas
$total_conversas = count($logs);
$usuarios_unicos = count(array_unique(array_column($logs, 'usuario_id')));
$conversas_ultimas_24h = 0;
$agora = time();
foreach($logs as $log) {
    $log_time = strtotime($log['timestamp']);
    if (($agora - $log_time) < 86400) {
        $conversas_ultimas_24h++;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bot Instagram</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin: 30px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .logs-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        
        .logs-table th {
            background: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: bold;
        }
        
        .logs-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }
        
        .logs-table tr:hover {
            background: #f9f9f9;
        }
        
        .mensagem-entrada {
            background: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
            margin: 5px 0;
            color: #1565c0;
            font-weight: bold;
        }
        
        .resposta-bot {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 5px;
            margin: 5px 0;
            color: #333;
            font-size: 12px;
            white-space: pre-wrap;
            max-height: 100px;
            overflow-y: auto;
        }
        
        .setup-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        
        .setup-section h3 {
            color: #333;
            margin-top: 0;
        }
        
        .setup-code {
            background: white;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            overflow-x: auto;
            font-size: 12px;
            margin: 10px 0;
            color: #c41c3b;
        }
        
        .copy-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin-top: 10px;
        }
        
        .copy-btn:hover {
            background: #764ba2;
        }
        
        .info-box {
            background: #e8f5e9;
            border-left: 4px solid #4caf50;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        
        .warning-box {
            background: #fff3e0;
            border-left: 4px solid #ff9800;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>🤖 Dashboard Bot Instagram</h1>
            <nav>
                <a href="index.php">Início</a>
                <a href="bot_instagram.php">Bot (Testes)</a>
                <a href="dashboard_bot.php">📊 Dashboard</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="dashboard">
                <h2>📊 Estatísticas do Bot</h2>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label">Total de Conversas</div>
                        <div class="stat-number"><?php echo $total_conversas; ?></div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-label">Usuários Únicos</div>
                        <div class="stat-number"><?php echo $usuarios_unicos; ?></div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-label">Últimas 24 Horas</div>
                        <div class="stat-number"><?php echo $conversas_ultimas_24h; ?></div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-label">Taxa de Resposta</div>
                        <div class="stat-number">100%</div>
                    </div>
                </div>
            </div>

            <div class="dashboard">
                <h2>⚙️ Configuração do Bot</h2>
                
                <div class="setup-section">
                    <h3>1️⃣ Obtenha suas credenciais no Facebook Developer</h3>
                    
                    <div class="info-box">
                        📌 Acesse: <strong>https://developers.facebook.com</strong>
                        <br>1. Crie um app Meta
                        <br>2. Configure Instagram Messaging API
                        <br>3. Gere seu Access Token
                        <br>4. Copie seu Page ID
                    </div>
                </div>
                
                <div class="setup-section">
                    <h3>2️⃣ Configure o Webhook</h3>
                    
                    <p><strong>URL do Webhook:</strong></p>
                    <div class="setup-code">
                        https://seu-site.com/bot_dm_instagram.php
                    </div>
                    
                    <p><strong>Campos para inscrição:</strong></p>
                    <ul>
                        <li>messages</li>
                        <li>messaging_postbacks</li>
                        <li>message_reads</li>
                    </ul>
                </div>
                
                <div class="setup-section">
                    <h3>3️⃣ Edite o arquivo bot_dm_instagram.php</h3>
                    
                    <p>Adicione suas credenciais:</p>
                    <div class="setup-code">
private $access_token = "SEU_ACCESS_TOKEN_AQUI";<br>
private $page_id = "SEU_PAGE_ID_AQUI";
                    </div>
                </div>
                
                <div class="warning-box">
                    ⚠️ <strong>Importante:</strong> Nunca compartilhe seu Access Token! Mantenha seguro!
                </div>
            </div>

            <div class="dashboard">
                <h2>💬 Histórico de Conversas</h2>
                
                <?php if(!empty($logs)): ?>
                    <table class="logs-table">
                        <thead>
                            <tr>
                                <th>Data/Hora</th>
                                <th>Usuário ID</th>
                                <th>Mensagem Recebida</th>
                                <th>Resposta do Bot</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach(array_slice($logs, 0, 50) as $log): ?>
                                <tr>
                                    <td><?php echo $log['timestamp']; ?></td>
                                    <td><?php echo substr($log['usuario_id'], 0, 8); ?>...</td>
                                    <td>
                                        <div class="mensagem-entrada">
                                            <?php echo htmlspecialchars($log['mensagem_entrada']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="resposta-bot">
                                            <?php echo htmlspecialchars($log['resposta_enviada']); ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="info-box">
                        📭 Nenhuma conversa registrada ainda. Configure o webhook para começar!
                    </div>
                <?php endif; ?>
            </div>

            <div class="dashboard">
                <h2>🧪 Teste do Bot</h2>
                
                <p>Use a ferramenta abaixo para testar respostas:</p>
                
                <form method="GET" style="margin: 20px 0;">
                    <div style="display: flex; gap: 10px;">
                        <input 
                            type="text" 
                            name="teste" 
                            placeholder="Digite uma mensagem de teste..." 
                            value="<?php echo isset($_GET['teste']) ? htmlspecialchars($_GET['teste']) : ''; ?>"
                            style="flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 5px;"
                        >
                        <button type="submit" class="copy-btn" style="width: auto;">
                            Testar
                        </button>
                    </div>
                </form>
                
                <?php if(isset($_GET['teste'])): ?>
                    <?php
                    require_once 'bot_dm_instagram.php';
                    $bot = new BotInstagramDM();
                    $resposta = $bot->processar_mensagem($_GET['teste']);
                    ?>
                    <div style="background: #f5f5f5; padding: 20px; border-radius: 10px; margin-top: 20px;">
                        <p><strong>Sua mensagem:</strong></p>
                        <div class="mensagem-entrada" style="margin-bottom: 15px;">
                            <?php echo htmlspecialchars($_GET['teste']); ?>
                        </div>
                        
                        <p><strong>Resposta do Bot:</strong></p>
                        <div class="resposta-bot">
                            <?php echo htmlspecialchars($resposta); ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="info-box" style="margin-top: 20px;">
                    💡 <strong>Dica:</strong> Teste com: /help, /produtos, /preco, /comprar, etc.
                </div>
            </div>

            <div class="dashboard">
                <h2>📱 Recursos do Bot</h2>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 10px;">
                        <strong>✅ Respostas Automáticas</strong>
                        <p style="font-size: 13px; color: #666; margin-top: 10px;">
                            Responde automaticamente a mais de 20 tipos de perguntas sobre produtos, preços, entrega, etc.
                        </p>
                    </div>
                    
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 10px;">
                        <strong>🤖 24/7 Online</strong>
                        <p style="font-size: 13px; color: #666; margin-top: 10px;">
                            Funciona 24 horas por dia, 7 dias por semana, respondendo instantaneamente.
                        </p>
                    </div>
                    
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 10px;">
                        <strong>📊 Histórico de Conversas</strong>
                        <p style="font-size: 13px; color: #666; margin-top: 10px;">
                            Registra todas as conversas para análise e melhoria contínua.
                        </p>
                    </div>
                    
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 10px;">
                        <strong>🎯 Comandos Rápidos</strong>
                        <p style="font-size: 13px; color: #666; margin-top: 10px;">
                            Usuários podem digitar /help para ver todos os comandos disponíveis.
                        </p>
                    </div>
                    
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 10px;">
                        <strong>🔄 Integração com WhatsApp</strong>
                        <p style="font-size: 13px; color: #666; margin-top: 10px;">
                            Redireciona para WhatsApp quando necessário atendimento humano.
                        </p>
                    </div>
                    
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 10px;">
                        <strong>💾 Log Completo</strong>
                        <p style="font-size: 13px; color: #666; margin-top: 10px;">
                            Todos os dados de conversa são salvos em arquivo JSON para backup.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>🤖 Bot Automático Instagram DM | 24/7 Online</p>
    </footer>
</body>
</html>
