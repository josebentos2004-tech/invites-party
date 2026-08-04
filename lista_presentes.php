<?php
require_once 'config.php';

// 1. Captura o ID do evento via URL (?id=1)
$dono_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Se não houver ID na URL, busca o evento mais recente como fallback
if ($dono_id <= 0) {
    $res_first = $conn->query("SELECT id FROM donos_eventos ORDER BY id DESC LIMIT 1");
    if ($res_first && $res_first->num_rows > 0) {
        $row_first = $res_first->fetch_assoc();
        $dono_id = (int)$row_first['id'];
    } else {
        die("Evento não encontrado. Por favor, aceda através do link do convite.");
    }
}

// 2. Procura os dados do anfitrião/evento
$stmt_evento = $conn->prepare("SELECT anfitriao1, anfitriao2, tipo_evento FROM donos_eventos WHERE id = ?");
$stmt_evento->bind_param("i", $dono_id);
$stmt_evento->execute();
$res_evento = $stmt_evento->get_result();

if ($res_evento->num_rows === 0) {
    die("Evento inválido.");
}
$evento = $res_evento->fetch_assoc();

// Nome de exibição dos anfitriões
$anfitrioes = htmlspecialchars($evento['anfitriao1']);
if (!empty($evento['anfitriao2'])) {
    $anfitrioes .= " & " . htmlspecialchars($evento['anfitriao2']);
}

// 3. BUSCA OS PRESENTES REGISTADOS NA TABELA 'presentes_evento' PARA ESTE DONO DE EVENTO
$stmt_presentes = $conn->prepare("SELECT * FROM presentes_evento WHERE dono_evento_id = ? ORDER BY categoria DESC, id DESC");
$stmt_presentes->bind_param("i", $dono_id);
$stmt_presentes->execute();
$presentes = $stmt_presentes->get_result();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Presentes - <?php echo $anfitrioes; ?></title>
    
    <!-- Fonte Montserrat & Ícones FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f7f5f0;
            color: #332d2b;
            min-height: 100vh;
            padding: 30px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            max-width: 500px;
            width: 100%;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 1.6rem;
            color: #1e3c72;
            margin-bottom: 6px;
        }

        .header p {
            font-size: 0.9rem;
            color: #666;
        }

        .secao-titulo {
            font-size: 1rem;
            font-weight: 700;
            color: #1e3c72;
            margin: 20px 0 10px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-presente {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            border: 1px solid #eae5dc;
        }

        .card-presente h3 {
            font-size: 1rem;
            color: #333;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-presente p {
            font-size: 0.85rem;
            color: #555;
            margin-bottom: 4px;
        }

        .dado-destaque {
            font-family: monospace;
            background: #f0f4f8;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            color: #1e3c72;
            display: inline-block;
            margin-top: 4px;
            font-size: 0.9rem;
        }

        .sem-presentes {
            background: white;
            padding: 30px;
            border-radius: 14px;
            text-align: center;
            color: #777;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        }

        .btn-voltar {
            display: inline-block;
            margin-top: 25px;
            color: #1e3c72;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .btn-voltar:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🎁 Lista de Presentes</h1>
        <p>Evento de <strong><?php echo $anfitrioes; ?></strong></p>
    </div>

    <?php if ($presentes && $presentes->num_rows > 0): ?>
        <?php while ($item = $presentes->fetch_assoc()): ?>
            
            <div class="card-presente">
                <?php if ($item['categoria'] === 'transferencia'): ?>
                    <!-- EXIBIÇÃO DE TRANSFERÊNCIA (EXPRESS / IBAN) -->
                    <h3><i class="fa-solid fa-money-bill-transfer" style="color: #27ae60;"></i> <?php echo htmlspecialchars($item['tipo_pagamento'] ?? 'Transferência / Express'); ?></h3>
                    
                    <?php if (!empty($item['numero_express'])): ?>
                        <p><strong>Express / Telefone:</strong></p>
                        <span class="dado-destaque"><?php echo htmlspecialchars($item['numero_express']); ?></span>
                    <?php endif; ?>

                    <?php if (!empty($item['iban'])): ?>
                        <p style="margin-top: 6px;"><strong>IBAN:</strong></p>
                        <span class="dado-destaque"><?php echo htmlspecialchars($item['iban']); ?></span>
                    <?php endif; ?>

                    <?php if (!empty($item['titular_conta'])): ?>
                        <p style="margin-top: 6px; font-size: 0.8rem; color: #777;">
                            Titular: <strong><?php echo htmlspecialchars($item['titular_conta']); ?></strong>
                        </p>
                    <?php endif; ?>

                <?php else: ?>
                    <!-- EXIBIÇÃO DE PRESENTE FÍSICO -->
                    <h3><i class="fa-solid fa-gift" style="color: #e67e22;"></i> <?php echo htmlspecialchars($item['nome_item']); ?></h3>
                    
                    <?php if (!empty($item['descricao_item'])): ?>
                        <p style="color: #666; font-size: 0.85rem; margin-top: 4px;">
                            <?php echo htmlspecialchars($item['descricao_item']); ?>
                        </p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

        <?php endwhile; ?>
    <?php else: ?>
        <div class="sem-presentes">
            <i class="fa-solid fa-box-open fa-2x" style="margin-bottom: 10px; color: #ccc;"></i>
            <p>Os anfitriões ainda não cadastraram sugestões na lista de presentes.</p>
        </div>
    <?php endif; ?>

    <div style="text-align: center;">
        <a href="index.php?id=<?php echo $dono_id; ?>" class="btn-voltar">
            <i class="fa-solid fa-arrow-left"></i> Voltar ao Convite
        </a>
    </div>
</div>

</body>
</html>