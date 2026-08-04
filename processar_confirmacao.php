<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Captura os dados enviados pelo formulário
    $dono_evento_id = isset($_POST['dono_evento_id']) ? (int)$_POST['dono_evento_id'] : 0;
    $nome_convidado = trim($_POST['nome'] ?? '');
    $telefone       = trim($_POST['whatsapp'] ?? '');
    $acompanhantes  = isset($_POST['acompanhantes']) ? (int)$_POST['acompanhantes'] : 0;

    // Validação de segurança
    if (empty($nome_convidado) || $dono_evento_id <= 0) {
        die("Erro: Dados inválidos para confirmação. Por favor, volte e tente novamente.");
    }

    // Gera o código único para o QR Code (Ex: FESTA-A1B2C3)
    $codigo_convite = "FESTA-" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));

    // INSERÇÃO EXATA NA TUA BASE DE DADOS
    $sql = "INSERT INTO convidados 
            (dono_evento_id, nome_convidado, telefone, codigo_convite, acompanhantes_permitidos, confirmado, data_confirmacao, checkin_realizado) 
            VALUES (?, ?, ?, ?, ?, 1, NOW(), 0)";

    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("Erro na preparação da consulta: " . $conn->error);
    }

    $stmt->bind_param("isssi", $dono_evento_id, $nome_convidado, $telefone, $codigo_convite, $acompanhantes);

    if (!$stmt->execute()) {
        die("Erro ao guardar confirmação: " . $stmt->error);
    }

} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu Convite da Festa</title>
    
    <!-- Biblioteca QR Code -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    
    <!-- Fontes e Ícones -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f7f5f0;
            color: #332d2b;
            text-align: center;
            padding: 30px 15px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        #cartao-convite {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 30px 20px;
            border-radius: 20px;
            max-width: 350px;
            width: 100%;
            margin-bottom: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        #cartao-convite h2 { 
            font-size: 1.3rem; 
            letter-spacing: 2px;
            margin-bottom: 15px; 
            text-transform: uppercase;
        }

        #cartao-convite p { 
            margin-bottom: 6px; 
            font-size: 0.9rem; 
        }
        
        .qr-box {
            background: white;
            padding: 15px;
            border-radius: 16px;
            display: inline-block;
            margin: 20px 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        #qr-canvas {
            display: block;
            margin: 0 auto;
        }

        .btn-download {
            background-color: #27ae60;
            color: white;
            padding: 15px 20px;
            border: none;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            max-width: 350px;
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-download:hover {
            background-color: #219150;
            transform: translateY(-2px);
        }

        .aviso {
            font-size: 0.8rem;
            color: #786e68;
            margin-top: 15px;
            max-width: 350px;
            line-height: 1.4;
        }

        .btn-voltar {
            margin-top: 20px;
            color: #1e3c72;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .btn-voltar:hover {
            text-decoration: underline;
        }
        
        #download-canvas {
            display: none;
        }
    </style>
</head>
<body>

    <!-- CARTÃO VISUAL DO CONVITE -->
    <div id="cartao-convite">
        <h2>🎟️ CONVITE OFICIAL</h2>
        <p style="font-size: 0.8rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 1px;">Convidado(a)</p>
        <p style="font-size: 1.3rem; font-weight: 700; color: #ffd700; margin-bottom: 12px;">
            <?php echo htmlspecialchars($nome_convidado); ?>
        </p>
        
        <p style="font-size: 0.85rem; opacity: 0.9;">
            Acompanhantes autorizados: <strong><?php echo $acompanhantes; ?></strong>
        </p>

        <div class="qr-box">
            <canvas id="qr-canvas"></canvas>
        </div>

        <p style="font-size: 0.75rem; opacity: 0.8;">Apresente este QR Code na portaria do evento.</p>
    </div>

    <!-- BOTÃO DOWNLOAD -->
    <button class="btn-download" onclick="baixarConvite()">
        <i class="fa-solid fa-download"></i> Salvar Convite na Galeria
    </button>
    
    <p class="aviso">💡 <strong>Dica:</strong> Se o download não iniciar automaticamente, tire um print de ecrã para apresentar na entrada!</p>

    <a href="index.php?id=<?php echo $dono_evento_id; ?>" class="btn-voltar"><i class="fa-solid fa-arrow-left"></i> Voltar ao Convite</a>

    <!-- Canvas Oculto para Baixar Imagem -->
    <canvas id="download-canvas"></canvas>

    <script>
    // Gerar QR Code com o codigo_convite
    const qr = new QRious({
        element: document.getElementById('qr-canvas'),
        value: '<?php echo $codigo_convite; ?>',
        size: 200,
        level: 'H'
    });

    function baixarConvite() {
        const qrCanvas = document.getElementById('qr-canvas');
        const canvas = document.getElementById('download-canvas');
        const ctx = canvas.getContext('2d');
        
        const width = 350;
        const height = 500;
        
        canvas.width = width * 2;
        canvas.height = height * 2;
        canvas.style.width = width + 'px';
        canvas.style.height = height + 'px';
        
        ctx.scale(2, 2);

        // Fundo Gradiente
        const gradient = ctx.createLinearGradient(0, 0, 0, height);
        gradient.addColorStop(0, '#1e3c72');
        gradient.addColorStop(1, '#2a5298');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, width, height);

        // Título
        ctx.fillStyle = 'white';
        ctx.font = 'bold 20px Montserrat, Arial';
        ctx.textAlign = 'center';
        ctx.fillText('🎟️ CONVITE OFICIAL', width / 2, 55);
        
        // Subtítulo
        ctx.font = '12px Montserrat, Arial';
        ctx.fillStyle = '#cccccc';
        ctx.fillText('CONVIDADO(A)', width / 2, 95);
        
        // Nome
        ctx.font = 'bold 20px Montserrat, Arial';
        ctx.fillStyle = '#ffd700';
        ctx.fillText('<?php echo addslashes(htmlspecialchars($nome_convidado)); ?>', width / 2, 125);
        
        // Acompanhantes
        ctx.font = '14px Montserrat, Arial';
        ctx.fillStyle = 'white';
        ctx.fillText('Acompanhantes autorizados: <?php echo $acompanhantes; ?>', width / 2, 160);
        
        // Caixa do QR Code
        const qrX = (width - 200) / 2;
        const qrY = 195;
        ctx.fillStyle = 'white';
        ctx.fillRect(qrX - 10, qrY - 10, 220, 220);
        
        // QR Code
        ctx.drawImage(qrCanvas, qrX, qrY, 200, 200);
        
        // Rodapé
        ctx.fillStyle = 'rgba(255,255,255,0.8)';
        ctx.font = '12px Montserrat, Arial';
        ctx.fillText('Apresente este QR Code na portaria.', width / 2, 450);
        
        // Baixar Imagem
        const link = document.createElement('a');
        link.download = 'Convite-<?php echo urlencode($nome_convidado); ?>.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
    </script>

</body>
</html>