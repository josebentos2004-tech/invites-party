<?php
require_once 'config.php';

$codigo = $_GET['codigo'] ?? '';
$convidado = null;
$erro = "";

// 1. Processa a confirmação de entrada enviada pelo formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_entrada'])) {
    $id_convidado = (int)$_POST['id_convidado'];
    
    $update = $conn->prepare("UPDATE convidados SET status = 'presente', data_entrada = NOW() WHERE id = ?");
    $update->bind_param("i", $id_convidado);
    $update->execute();

    // Recarrega a página limpa para voltar à câmera
    header("Location: portaria.php?sucesso=1");
    exit();
}

// 2. Se um código foi passado via URL (após o scanner ler), faz a busca no MySQL
if (!empty($codigo)) {
    $stmt = $conn->prepare("SELECT * FROM convidados WHERE codigo_unico = ?");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $convidado = $result->fetch_assoc();
    } else {
        $erro = "Código de convite não encontrado no sistema.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portaria - Validação de Convites</title>
    
    <!-- Leitor de QR Code -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background: #121212; 
            color: white; 
            padding: 20px 15px; 
            text-align: center; 
        }
        h1 { font-size: 1.3rem; margin-bottom: 15px; color: #fff; }

        /* CAMERA CONTAINER */
        #reader { 
            width: 100%; 
            max-width: 360px; 
            margin: 0 auto; 
            border-radius: 12px; 
            overflow: hidden; 
            background: #000;
        }

        /* CARD DE CONFIRMAÇÃO DO CONVIDADO */
        .card-convidado {
            background: #1e1e1e;
            border: 2px solid #333;
            border-radius: 16px;
            max-width: 360px;
            margin: 10px auto;
            padding: 20px;
            text-align: left;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }

        .badge-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.8rem;
            margin-bottom: 12px;
            text-transform: uppercase;
        }
        .badge-ausente { background: #ff9800; color: #000; }
        .badge-presente { background: #e53935; color: #fff; }

        .campo { margin-bottom: 12px; }
        .campo label { font-size: 0.75rem; color: #888; display: block; text-transform: uppercase; }
        .campo span { font-size: 1.1rem; font-weight: bold; color: #fff; }

        .btn-confirmar {
            background: #2e7d32;
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-cancelar {
            display: block;
            text-align: center;
            background: #333;
            color: #ccc;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-top: 8px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        .alerta-sucesso {
            background: #2e7d32;
            color: white;
            padding: 12px;
            border-radius: 8px;
            max-width: 360px;
            margin: 0 auto 15px auto;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>🔒 Controle de Entrada</h1>

    <!-- MENSAGEM DE SUCESSO APÓS CONFIRMAR -->
    <?php if (isset($_GET['sucesso'])): ?>
        <div class="alerta-sucesso">✅ Entrada liberada com sucesso!</div>
    <?php endif; ?>

    <!-- SE UM QR CODE FOI LIDO, MOSTRA O FORMULÁRIO COM OS DADOS DO CONVIDADO -->
    <?php if ($convidado): ?>
        
        <div class="card-convidado">
            
            <?php if ($convidado['status'] === 'presente'): ?>
                <span class="badge-status badge-presente">🛑 ATENÇÃO: JÁ ENTROU!</span>
            <?php else: ?>
                <span class="badge-status badge-ausente">⏳ AGUARDANDO CONFIRMAÇÃO</span>
            <?php endif; ?>

            <div class="campo">
                <label>ID do Convidado</label>
                <span>#<?php echo $convidado['id']; ?></span>
            </div>

            <div class="campo">
                <label>Nome Completo</label>
                <span><?php echo htmlspecialchars($convidado['nome']); ?></span>
            </div>

            <div class="campo">
                <label>WhatsApp</label>
                <span><?php echo htmlspecialchars($convidado['whatsapp']); ?></span>
            </div>

            <div class="campo">
                <label>Acompanhantes Autorizados</label>
                <span>👥 <?php echo $convidado['acompanhantes']; ?> pessoa(s)</span>
            </div>

            <!-- Formulário para realizar a confirmação -->
            <?php if ($convidado['status'] === 'ausente'): ?>
                <form method="POST">
                    <input type="hidden" name="id_convidado" value="<?php echo $convidado['id']; ?>">
                    <button type="submit" name="confirmar_entrada" class="btn-confirmar">✅ LIBERAR ENTRADA</button>
                </form>
            <?php else: ?>
                <p style="color: #ef5350; font-size: 0.85rem; margin-top: 10px;">
                    ⚠️ Este QR Code já foi utilizado às 
                    <strong><?php echo date('H:i', strtotime($convidado['data_entrada'])); ?>h</strong>.
                </p>
            <?php endif; ?>

            <a href="portaria.php" class="btn-cancelar">🔄 Cancelar / Voltar para Câmera</a>
        </div>

    <?php elseif ($erro): ?>

        <div class="card-convidado" style="border-color: #e53935; text-align: center;">
            <h3 style="color: #ef5350; margin-bottom: 10px;">❌ Não Encontrado</h3>
            <p style="font-size: 0.9rem; margin-bottom: 15px;"><?php echo $erro; ?></p>
            <a href="portaria.php" class="btn-cancelar">🔄 Tentar Novamente</a>
        </div>

    <?php else: ?>

        <!-- LEITOR DE CÂMERA (Só aparece se nenhum convidado estiver selecionado) -->
        <div id="reader"></div>
        <p style="font-size: 0.85rem; color: #aaa; margin-top: 15px;">Aponte a câmera para o QR Code do convidado.</p>

        <script>
            function onScanSuccess(decodedText) {
                // Redireciona com o código lido direto no parâmetro da URL
                window.location.href = "portaria.php?codigo=" + encodeURIComponent(decodedText);
            }

            let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 240 });
            html5QrcodeScanner.render(onScanSuccess);
        </script>

    <?php endif; ?>

</body>
</html>