<?php
// registo_dono.php (ou o nome que preferires dar ao ficheiro)
session_start();
require_once 'config.php';

// Se o utilizador já estiver logado, redireciona para o Dashboard
if (isset($_SESSION['dono_evento_id'])) {
    header("Location: dashboard.php");
    exit;
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $anfitriao1 = trim($_POST['anfitriao1'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $senha      = $_POST['senha'] ?? '';
    $confirmar  = $_POST['confirmar_senha'] ?? '';

    // Validações básicas
    if (empty($anfitriao1) || empty($email) || empty($senha) || empty($confirmar)) {
        $erro = "Por favor, preencha todos os campos obrigatórios!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "E-mail inválido!";
    } elseif ($senha !== $confirmar) {
        $erro = "As senhas não coincidem!";
    } elseif (strlen($senha) < 6) {
        $erro = "A senha deve ter pelo menos 6 caracteres!";
    } else {
        // Verificar se o e-mail já está registado na BD
        $stmt = $conn->prepare("SELECT id FROM donos_eventos WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $erro = "Este e-mail já está a ser utilizado!";
        } else {
            // Encripta a senha com hash seguro
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            // Insere o novo dono na base de dados (campos iniciais mínimos)
            $sql = "INSERT INTO donos_eventos (anfitriao1, email, senha, tipo_evento, local_salao, municipio_provincia, data_evento) 
                    VALUES (?, ?, ?, 'casamento', '', '', NOW())";

            $stmt_insert = $conn->prepare($sql);
            $stmt_insert->bind_param("sss", $anfitriao1, $email, $senha_hash);

            if ($stmt_insert->execute()) {
                // Inicia a sessão automaticamente após o registo
                $novo_id = $stmt_insert->insert_id;
                
                $_SESSION['dono_evento_id'] = $novo_id;
                $_SESSION['nome_anfitriao'] = $anfitriao1;

                // Redireciona para configurar os detalhes do evento
                header("Location: dados_evento.php");
                exit;
            } else {
                $erro = "Erro ao criar conta: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registo do Dono do Evento</title>
    <!-- Tailwind CSS via CDN para um design moderno e responsivo -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        
        <div class="text-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Criar Conta</h2>
            <p class="text-gray-500 text-sm mt-1">Gestão do Evento & Anfitrião</p>
        </div>

        <!-- Exibição de Mensagem de Erro -->
        <?php if ($erro): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg text-sm" role="alert">
                <p class="font-medium">Atenção</p>
                <p><?php echo htmlspecialchars($erro); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="space-y-5">
            
            <!-- Nome do Anfitrião -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Seu Nome / Anfitrião Principal</label>
                <input 
                    type="text" 
                    name="anfitriao1" 
                    placeholder="Ex: Liano ou Maria" 
                    value="<?php echo htmlspecialchars($_POST['anfitriao1'] ?? ''); ?>" 
                    required 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150"
                >
            </div>

            <!-- E-mail -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                <input 
                    type="email" 
                    name="email" 
                    placeholder="seuemail@exemplo.com" 
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                    required 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150"
                >
            </div>

            <!-- Palavra-passe -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Palavra-passe</label>
                <input 
                    type="password" 
                    name="senha" 
                    placeholder="••••••••" 
                    minlength="6" 
                    required 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150"
                >
            </div>

            <!-- Confirmar Palavra-passe -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar Palavra-passe</label>
                <input 
                    type="password" 
                    name="confirmar_senha" 
                    placeholder="••••••••" 
                    minlength="6" 
                    required 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150"
                >
            </div>

            <!-- Botão de Submissão -->
            <button 
                type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition duration-200 mt-2"
            >
                Criar Conta e Configurar Festa
            </button>
        </form>

        <!-- Link para Login -->
        <div class="text-center mt-6 border-t border-gray-100 pt-4">
            <p class="text-sm text-gray-600">
                Já tem uma conta? 
                <a href="login.php" class="text-blue-600 font-semibold hover:underline">Fazer Login</a>
            </p>
        </div>

    </div>

</body>
</html>