<?php
require_once 'auth.php';
require_once 'config.php';

// Garantir que a variável $dono_evento_id existe na sessão
$dono_evento_id = $_SESSION['dono_evento_id'] ?? null;

// Busca estatísticas dos convidados deste evento
$sql = "SELECT 
            COUNT(*) as total_convidados,
            SUM(CASE WHEN confirmado = 1 THEN 1 ELSE 0 END) as total_confirmados,
            SUM(CASE WHEN checkin_realizado = 1 THEN 1 ELSE 0 END) as total_checkin
        FROM convidados 
        WHERE dono_evento_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $dono_evento_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Painel do Evento</title>
    
    <!-- Tailwind CSS para design moderno -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Ícones FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    <!-- BARRA NAVEGAÇÃO SUPERIOR -->
    <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo / Título -->
                <div class="flex items-center">
                    <span class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-glass-cheers text-rose-600"></i> Painel do Evento
                    </span>
                </div>

                <!-- Links do Menu Principal (Desktop) -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="dashboard.php" class="px-3 py-2 rounded-md text-sm font-medium text-rose-600 bg-rose-50">
                        <i class="fa-solid fa-chart-line mr-1"></i> Dashboard
                    </a>
                    <a href="Vis_Evento.php" class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-rose-600 hover:bg-gray-50">
                        <i class="fa-solid fa-pen-to-square mr-1"></i> Dados do Evento
                    </a>
                    <a href="registro.php?id=<?php echo $dono_evento_id; ?>" target="_blank" class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-rose-600 hover:bg-gray-50">
                        <i class="fa-solid fa-user-plus mr-1"></i> Form. Presença
                    </a>
                    <a href="presentes.php" class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-rose-600 hover:bg-gray-50">
                        <i class="fa-solid fa-gift mr-1"></i> Presentes
                    </a>
                    <a href="portaria.php?id=<?php echo $dono_evento_id; ?>" target="_blank" class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-rose-600 hover:bg-gray-50">
                        <i class="fa-solid fa-door-open mr-1"></i> Portaria
                    </a>
                </div>

                <!-- Ações Direitas (Ver Convite & Sair) -->
                <div class="flex items-center space-x-3">
                    <a href="index.php?id=<?php echo $dono_evento_id; ?>" target="_blank" class="bg-rose-50 text-rose-600 border border-rose-200 px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-rose-100 transition flex items-center gap-1">
                        <i class="fa-solid fa-eye"></i> Ver Save the Day
                    </a>
                    <a href="logout.php" class="bg-gray-100 text-gray-600 hover:bg-red-50 hover:text-red-600 px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1">
                        <i class="fa-solid fa-right-from-bracket"></i> Sair
                    </a>
                </div>
            </div>
        </div>

        <!-- Menu Navegação Mobile (Sub-barral de acesso rápido) -->
        <div class="md:hidden border-t border-gray-100 bg-gray-50 px-4 py-2 flex overflow-x-auto space-x-2 text-xs">
            <a href="dashboard.php" class="px-3 py-1.5 bg-rose-600 text-white rounded-full font-medium whitespace-nowrap">Dashboard</a>
            <a href="dados_evento.php" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-full font-medium whitespace-nowrap">Dados do Evento</a>
            <a href="registro.php?id=<?php echo $dono_evento_id; ?>" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-full font-medium whitespace-nowrap">Form. Presença</a>
            <a href="presentes.php" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-full font-medium whitespace-nowrap">Presentes</a>
            <a href="portaria.php?id=<?php echo $dono_evento_id; ?>" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-full font-medium whitespace-nowrap">Portaria</a>
        </div>
    </nav>

    <!-- CONTEÚDO PRINCIPAL DO DASHBOARD -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Boas-vindas -->
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                Olá, <?php echo htmlspecialchars($_SESSION['nome_anfitriao'] ?? 'Anfitrião'); ?>! 👋
            </h1>
            <p class="text-sm text-gray-500 mt-1">Aqui está o resumo em tempo real da tua festa e dos teus convidados.</p>
        </div>

        <!-- CARTÕES DE ESTATÍSTICAS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            
            <!-- Card 1: Total de Convites -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Total de Convites</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['total_convidados'] ?? 0; ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
                        <i class="fa-solid fa-users text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Card 2: Confirmados (RSVP) -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Confirmados (RSVP)</p>
                        <h3 class="text-3xl font-bold text-emerald-600 mt-2"><?php echo $stats['total_confirmados'] ?? 0; ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600">
                        <i class="fa-solid fa-user-check text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Card 3: Entradas na Portaria -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Entradas na Portaria</p>
                        <h3 class="text-3xl font-bold text-blue-600 mt-2"><?php echo $stats['total_checkin'] ?? 0; ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                        <i class="fa-solid fa-clipboard-user text-xl"></i>
                    </div>
                </div>
            </div>

        </div>

        <!-- SEÇÃO DE ACESSO RÁPIDO (CARDS VISUAIS DE NAVEGAÇÃO) -->
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Ações e Atalhos do Sistema</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">

            <a href="dados_evento.php" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:border-rose-300 hover:shadow transition text-center flex flex-col items-center">
                <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-lg flex items-center justify-center mb-2">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700">Editar Evento</span>
            </a>

            <a href="registro.php?id=<?php echo $dono_evento_id; ?>" target="_blank" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:border-rose-300 hover:shadow transition text-center flex flex-col items-center">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center mb-2">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700">Link RSVP</span>
            </a>

            <a href="lista_presentes.php" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:border-rose-300 hover:shadow transition text-center flex flex-col items-center">
                <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center mb-2">
                    <i class="fa-solid fa-gift"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700">Lista Presentes</span>
            </a>

            <a href="portaria.php?id=<?php echo $dono_evento_id; ?>" target="_blank" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:border-rose-300 hover:shadow transition text-center flex flex-col items-center">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center mb-2">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700">Painel Portaria</span>
            </a>

            <a href="index.php?id=<?php echo $dono_evento_id; ?>" target="_blank" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:border-rose-300 hover:shadow transition text-center flex flex-col items-center">
                <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-lg flex items-center justify-center mb-2">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700">Ver Save the Day</span>
            </a>

        </div>

    </main>

</body>
</html>