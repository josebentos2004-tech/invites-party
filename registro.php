<?php 
require_once 'config.php';

// 1. Tenta capturar o ID do evento via URL (?id=1)
$dono_id = $_GET['id'] ?? null;

// 2. Se não houver ID na URL, busca o evento mais recente na BD como fallback
if (!$dono_id) {
    $res_first = $conn->query("SELECT id FROM donos_eventos ORDER BY id DESC LIMIT 1");
    if ($res_first && $res_first->num_rows > 0) {
        $row_first = $res_first->fetch_assoc();
        $dono_id = $row_first['id'];
    } else {
        die("Nenhum evento foi encontrado. Por favor, aceda através do link do convite principal.");
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Presença</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px 25px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .header-title {
            text-align: center;
            margin-bottom: 25px;
        }
        .header-title h1 {
            font-size: 1.6rem;
            color: #1e3c72;
            margin-bottom: 8px;
        }
        .header-title p {
            font-size: 0.9rem;
            color: #666;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 6px;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border 0.3s;
        }
        input:focus, select:focus {
            border-color: #2a5298;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #27ae60;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .btn-submit:hover {
            background: #219150;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-title">
        <h1>🎉 Confirmação de Presença</h1>
        <p>Preencha os dados abaixo para gerar o seu convite individual com QR Code.</p>
    </div>

    <!-- Envia os dados para a tela que salva no banco e gera a imagem -->
    <form action="processar_confirmacao.php" method="POST">
        
        <!-- CAMPO ESSENCIAL ADICIONADO: Envia o ID da festa para o processar_confirmacao.php -->
        <input type="hidden" name="dono_evento_id" value="<?php echo $dono_id; ?>">

        <div class="form-group">
            <label for="nome">Seu Nome Completo:</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: Maria Silva" required>
        </div>

        <div class="form-group">
            <label for="whatsapp">Seu WhatsApp (com DDD):</label>
            <input type="tel" id="whatsapp" name="whatsapp" placeholder="Ex: 923000000" required>
        </div>

        <div class="form-group">
            <label for="acompanhantes">Quantos acompanhantes você vai levar?</label>
            <select id="acompanhantes" name="acompanhantes">
                <option value="0">Vou sozinho(a)</option>
                <option value="1">+ 1 Acompanhante</option>
                <option value="2">+ 2 Acompanhantes</option>
                <option value="3">+ 3 Acompanhantes</option>
            </select>
        </div>

        <button type="submit" class="btn-submit">Confirmar e Gerar QR Code 🎟️</button>
    </form>
</div>

</body>
</html>