<?php
session_start();
require_once 'config.php'; // Teu ficheiro de conexão com a BD

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    if (!empty($email) && !empty($senha)) {
        $stmt = $conn->prepare("SELECT id, anfitriao1, senha FROM donos_eventos WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($senha, $user['senha'])) {
                $_SESSION['dono_evento_id'] = $user['id'];
                $_SESSION['nome_anfitriao'] = $user['anfitriao1'];

                header("Location: dashboard.php");
                exit;
            } else {
                $erro = "Senha incorreta!";
            }
        } else {
            $erro = "E-mail não encontrado!";
        }
    } else {
        $erro = "Preencha todos os campos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login - Painel do Evento</title>
</head>
<body>
    <h2>Entrar no Painel</h2>
    <?php if ($erro): ?><p style="color: red;"><?php echo $erro; ?></p><?php endif; ?>

    <form method="POST">
        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>