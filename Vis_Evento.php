<?php
require_once 'config.php';

// 1. Captura o ID do evento via URL (?id=1)
$dono_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Se não houver ID na URL, procura o evento mais recente como fallback
if ($dono_id <= 0) {
    $res_first = $conn->query("SELECT id FROM donos_eventos WHERE ativo = 1 ORDER BY id DESC LIMIT 1");
    if ($res_first && $res_first->num_rows > 0) {
        $row_first = $res_first->fetch_assoc();
        $dono_id = (int)$row_first['id'];
    } else {
        die("Nenhum evento encontrado ou o evento está inativo.");
    }
}

// 2. Busca todos os dados do evento na tabela 'donos_eventos'
$stmt = $conn->prepare("SELECT * FROM donos_eventos WHERE id = ? AND ativo = 1");
$stmt->bind_param("i", $dono_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Evento não encontrado ou indisponível.");
}

$evento = $res->fetch_assoc();

// Formatação do Nome dos Anfitriões
$anfitrioes = htmlspecialchars($evento['anfitriao1']);
if (!empty($evento['anfitriao2'])) {
    $anfitrioes .= " & " . htmlspecialchars($evento['anfitriao2']);
}

// Formatação da Data e Hora
$data_timestamp = strtotime($evento['data_evento']);
$data_formatada = date('d/m/Y', $data_timestamp);
$hora_formatada = date('H:i', $data_timestamp);

// Título do Evento por Tipo
$tipos_evento = [
    'casamento' => 'Nosso Casamento',
    'aniversario' => 'Aniversário',
    'formatura' => 'Minha Formatura',
    'outro' => 'Convite Especial'
];
$titulo_evento = $tipos_evento[$evento['tipo_evento']] ?? 'Convite Especial';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_evento . " - " . $anfitrioes; ?></title>
    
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
            max-width: 480px;
            width: 100%;
        }

        .card-evento {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            border: 1px solid #eae5dc;
            text-align: center;
        }

        .subtitulo-top {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #8c827a;
            margin-bottom: 5px;
        }

        .titulo-anfitrioes {
            font-size: 1.6rem;
            color: #1e3c72;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .data-box {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 15px;
            border-radius: 14px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .data-item i {
            margin-right: 6px;
            color: #ffd700;
        }

        .data-item span {
            font-weight: 600;
            font-size: 1rem;
        }

        .secao-info {
            text-align: left;
            margin-bottom: 20px;
            padding: 15px;
            background: #faf8f5;
            border-radius: 12px;
            border-left: 4px solid #1e3c72;
        }

        .secao-info h3 {
            font-size: 0.95rem;
            color: #1e3c72;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .secao-info p {
            font-size: 0.88rem;
            color: #555;
            line-height: 1.4;
        }

        .btn-mapa {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            font-size: 0.8rem;
            color: #27ae60;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-mapa:hover {
            text-decoration: underline;
        }

        .acoes-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-acao {
            padding: 14px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-confirmar {
            background: #27ae60;
            color: white;
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.25);
        }

        .btn-confirmar:hover {
            background: #219150;
        }

        .btn-presentes {
            background: #ffffff;
            color: #1e3c72;
            border: 2px solid #1e3c72;
        }

        .btn-presentes:hover {
            background: #f0f4f8;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card-evento">
        <p class="subtitulo-top"><?php echo $titulo_evento; ?></p>
        <h1 class="titulo-anfitrioes"><?php echo $anfitrioes; ?></h1>

        <!-- DATA E HORA -->
        <div class="data-box">
            <div class="data-item">
                <i class="fa-solid fa-calendar-day"></i>
                <span><?php echo $data_formatada; ?></span>
            </div>
            <div class="data-item">
                <i class="fa-solid fa-clock"></i>
                <span><?php echo $hora_formatada; ?>h</span>
            </div>
        </div>

        <!-- LOCAL DA IGREJA (SE HOUVER - TÍPICO DE CASAMENTOS) -->
        <?php if (!empty($evento['local_igreja'])): ?>
            <div class="secao-info">
                <h3><i class="fa-solid fa-church"></i> Cerimónia Religiosa</h3>
                <p><strong><?php echo htmlspecialchars($evento['local_igreja']); ?></strong></p>
                <?php if (!empty($evento['maps_igreja'])): ?>
                    <a href="<?php echo htmlspecialchars($evento['maps_igreja']); ?>" target="_blank" class="btn-mapa">
                        <i class="fa-solid fa-location-dot"></i> Ver no Google Maps
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- LOCAL DO SALÃO / FESTA -->
        <div class="secao-info">
            <h3><i class="fa-solid fa-glass-cheers"></i> Copo d'Água / Recepção</h3>
            <p><strong><?php echo htmlspecialchars($evento['local_salao']); ?></strong></p>
            <p><?php echo htmlspecialchars($evento['municipio_provincia']); ?></p>
            
            <?php if (!empty($evento['endereco_detalhado'])): ?>
                <p style="font-size: 0.8rem; color: #777; margin-top: 4px;">
                    <?php echo htmlspecialchars($evento['endereco_detalhado']); ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($evento['maps_salao'])): ?>
                <a href="<?php echo htmlspecialchars($evento['maps_salao']); ?>" target="_blank" class="btn-mapa">
                    <i class="fa-solid fa-location-dot"></i> Ver no Google Maps
                </a>
            <?php endif; ?>
        </div>

        <!-- BOTÕES DE NAVEGAÇÃO / AÇÃO -->
        <div class="acoes-container">
            <a href="registro.php?id=<?php echo $dono_id; ?>" class="btn-acao btn-confirmar">
                <i class="fa-solid fa-check-circle"></i> Confirmar Presença
            </a>

            <a href="lista_presentes.php?id=<?php echo $dono_id; ?>" class="btn-acao btn-presentes">
                <i class="fa-solid fa-gift"></i> Ver Lista de Presentes
            </a>
        </div>
    </div>
</div>

</body>
</html>