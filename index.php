<?php
// index.php
session_start();
require_once 'config.php';

// Obtém o ID do evento via URL (?id=1) ou usa o ID da sessão ativa (se o dono estiver logado)
$dono_id = $_GET['id'] ?? $_SESSION['dono_evento_id'] ?? null;

// Se não houver ID especificado, tenta procurar o primeiro evento registado como fallback
if (!$dono_id) {
    $res_first = $conn->query("SELECT id FROM donos_eventos ORDER BY id DESC LIMIT 1");
    if ($res_first && $res_first->num_rows > 0) {
        $row_first = $res_first->fetch_assoc();
        $dono_id = $row_first['id'];
    } else {
        die("Nenhum evento encontrado na base de dados. <a href='registo_dono.php'>Criar Evento</a>");
    }
}

// Procura os dados do evento na base de dados
$stmt = $conn->prepare("SELECT anfitriao1, tipo_evento, local_salao, municipio_provincia, data_evento FROM donos_eventos WHERE id = ?");
$stmt->bind_param("i", $dono_id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    die("Evento não encontrado.");
}

$evento = $resultado->fetch_assoc();

// Formatação da Data em Português
$dateTime = new DateTime($evento['data_evento']);
$diasSemana = ['DOMINGO', 'SEGUNDA-FEIRA', 'TERÇA-FEIRA', 'QUARTA-FEIRA', 'QUINTA-FEIRA', 'SEXTA-FEIRA', 'SÁBADO'];
$meses = ['', 'JANEIRO', 'FEVEREIRO', 'MARÇO', 'ABRIL', 'MAIO', 'JUNHO', 'JULHO', 'AGOSTO', 'SETEMBRO', 'OUTUBRO', 'NOVEMBRO', 'DEZEMBRO'];

$diaSemanaStr = $diasSemana[$dateTime->format('w')];
$dataFormatadaStr = $dateTime->format('d') . ' DE ' . $meses[(int)$dateTime->format('n')] . ' DE ' . $dateTime->format('Y');

// ISO Date para o Temporizador JavaScript
$isoDataEvento = $dateTime->format('Y-m-d\TH:i:s');
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convite de <?php echo htmlspecialchars(ucfirst($evento['tipo_evento'])); ?> - <?php echo htmlspecialchars($evento['anfitriao1']); ?></title>
    
    <!-- Fontes Clássicas Elegantes -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Ícones FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f7f5f0;
            color: #332d2b;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px 15px;
        }

        .convite-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            padding: 40px 25px 30px 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.06);
            border: 1px solid #eae5dc;
            text-align: center;
            position: relative;
        }

        .data-header {
            font-family: 'Cormorant Garamond', serif;
            letter-spacing: 4px;
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #665d58;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .data-header::before, .data-header::after {
            content: "";
            height: 1px;
            width: 40px;
            background-color: #a89f91;
        }

        .data-destaque {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: #4a3e39;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .local-principal {
            margin-bottom: 30px;
        }

        .local-principal h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #524741;
            margin-bottom: 8px;
        }

        .local-principal p {
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            color: #786e68;
            text-transform: uppercase;
            line-height: 1.6;
        }

        .countdown-title {
            font-size: 0.75rem;
            letter-spacing: 1px;
            color: #665d58;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .timer-box {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 35px;
        }

        .timer-unit {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .timer-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 600;
            color: #2b1f1a;
            line-height: 1;
        }

        .timer-dots {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            color: #665d58;
            line-height: 1;
            margin-top: -2px;
        }

        .timer-label {
            font-size: 0.6rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #8c827a;
            margin-top: 6px;
        }

        .instrucao {
            font-size: 0.7rem;
            letter-spacing: 2px;
            color: #786e68;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .grid-botoes {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px 10px;
            margin-bottom: 20px;
        }

        .btn-circle-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #4a3e39;
        }

        .circle-icon {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            border: 1.5px solid #8c7365;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            margin-bottom: 8px;
        }

        .circle-icon i {
            font-size: 1.6rem;
            color: #6b4355;
        }

        .btn-circle-item:hover .circle-icon {
            transform: translateY(-3px);
            background: #fdfaf7;
            border-color: #6b4355;
            box-shadow: 0 6px 15px rgba(107, 67, 85, 0.15);
        }

        .btn-label {
            font-size: 0.65rem;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            font-weight: 500;
            color: #4a3e39;
            text-align: center;
            line-height: 1.2;
            max-width: 90px;
        }

        .portaria-footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px dashed #e2dad0;
        }

        .portaria-footer a {
            font-size: 0.65rem;
            letter-spacing: 1px;
            color: #a89f91;
            text-decoration: none;
            text-transform: uppercase;
        }

        .portaria-footer a:hover {
            color: #6b4355;
        }
    </style>
</head>
<body>

    <div class="convite-card">
        
        <!-- DATA DO EVENTO -->
        <div class="data-header"><?php echo htmlspecialchars($diaSemanaStr); ?></div>
        <div class="data-destaque"><?php echo htmlspecialchars($dataFormatadaStr); ?></div>

        <!-- LOCAL -->
        <div class="local-principal">
            <h2><?php echo htmlspecialchars(!empty($evento['local_salao']) ? $evento['local_salao'] : 'LOCAL A DEFINIR'); ?></h2>
            <p><?php echo htmlspecialchars(!empty($evento['municipio_provincia']) ? $evento['municipio_provincia'] : 'LOCALIZAÇÃO A DEFINIR'); ?></p>
        </div>

        <!-- CONTAGEM REGRESSIVA -->
        <div class="countdown-title">Contagem regressiva</div>
        <div class="timer-box">
            <div class="timer-unit">
                <span class="timer-num" id="dias">00</span>
                <span class="timer-label">DIAS</span>
            </div>
            <div class="timer-dots">:</div>
            <div class="timer-unit">
                <span class="timer-num" id="horas">00</span>
                <span class="timer-label">HORAS</span>
            </div>
            <div class="timer-dots">:</div>
            <div class="timer-unit">
                <span class="timer-num" id="minutos">00</span>
                <span class="timer-label">MINUTOS</span>
            </div>
            <div class="timer-dots">:</div>
            <div class="timer-unit">
                <span class="timer-num" id="segundos">00</span>
                <span class="timer-label">SEGUNDOS</span>
            </div>
        </div>

        <!-- INSTRUÇÃO -->
        <div class="instrucao">CLIQUE PARA INTERAGIR:</div>

        <!-- BOTÕES EM GRID CIRCULAR -->
        <div class="grid-botoes">
            
            <!-- 1. LOCAL SALÃO (Google Maps) -->
            <a href="https://maps.google.com/?q=<?php echo urlencode($evento['local_salao'] . ' ' . $evento['municipio_provincia']); ?>" target="_blank" class="btn-circle-item">
                <div class="circle-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <span class="btn-label">LOCAL SALÃO</span>
            </a>

            <!-- 2. CONFIRMAR PRESENÇA (Aponta para registro.php) -->
            <a href="registro.php?id=<?php echo $dono_id; ?>" class="btn-circle-item">
                <div class="circle-icon">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <span class="btn-label">CONFIRMAR PRESENÇA</span>
            </a>

            <!-- 3. LISTA DE PRESENTES (Aponta para presentes.php) -->
            <a href="presentes.php?id=<?php echo $dono_id; ?>" class="btn-circle-item">
                <div class="circle-icon">
                    <i class="fa-solid fa-gift"></i>
                </div>
                <span class="btn-label">PRESENTES</span>
            </a>

            <!-- 4. DASHBOARD / PAINEL (Aponta para dashboard.php) -->
            <a href="dashboard.php" class="btn-circle-item">
                <div class="circle-icon">
                    <i class="fa-solid fa-user-gear"></i>
                </div>
                <span class="btn-label">PAINEL DONO</span>
            </a>

            <!-- 5. CRIAR EVENTO (Aponta para registo_dono.php) -->
            <a href="registo_dono.php" class="btn-circle-item">
                <div class="circle-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <span class="btn-label">CRIAR CONTA</span>
            </a>

            <!-- 6. LOGIN (Aponta para login.php) -->
            <a href="login.php" class="btn-circle-item">
                <div class="circle-icon">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </div>
                <span class="btn-label">ENTRAR</span>
            </a>

        </div>

        <!-- FOOTER DISCRETO PORTARIA (Aponta para portaria.php) -->
        <div class="portaria-footer">
            <a href="portaria.php?id=<?php echo $dono_id; ?>"><i class="fa-solid fa-lock"></i> Acesso Portaria</a>
        </div>

    </div>

    <!-- SCRIPT DA CONTAGEM REGRESSIVA -->
    <script>
        const dataEventoStr = "<?php echo $isoDataEvento; ?>";
        const dataEvento = new Date(dataEventoStr).getTime();

        const timer = setInterval(function() {
            const agora = new Date().getTime();
            const distancia = dataEvento - agora;

            if (distancia < 0) {
                clearInterval(timer);
                document.getElementById("dias").innerText = "00";
                document.getElementById("horas").innerText = "00";
                document.getElementById("minutos").innerText = "00";
                document.getElementById("segundos").innerText = "00";
                return;
            }

            const d = Math.floor(distancia / (1000 * 60 * 60 * 24));
            const h = Math.floor((distancia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((distancia % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((distancia % (1000 * 60)) / 1000);

            document.getElementById("dias").innerText = d < 10 ? '0' + d : d;
            document.getElementById("horas").innerText = h < 10 ? '0' + h : h;
            document.getElementById("minutos").innerText = m < 10 ? '0' + m : m;
            document.getElementById("segundos").innerText = s < 10 ? '0' + s : s;
        }, 1000);
    </script>

</body>
</html>