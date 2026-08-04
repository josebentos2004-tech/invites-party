<?php
require_once 'auth.php';
require_once 'config.php';

// Adicionar Novo Presente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao_adicionar'])) {
    $categoria      = $_POST['categoria'];
    $tipo_pagamento = $_POST['tipo_pagamento'] ?? NULL;
    $numero_express = $_POST['numero_express'] ?? NULL;
    $iban           = $_POST['iban'] ?? NULL;
    $titular_conta  = $_POST['titular_conta'] ?? NULL;
    $nome_item      = $_POST['nome_item'] ?? NULL;
    $descricao_item = $_POST['descricao_item'] ?? NULL;

    $sql = "INSERT INTO presentes_evento (dono_evento_id, categoria, tipo_pagamento, numero_express, iban, titular_conta, nome_item, descricao_item) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssss", $dono_evento_id, $categoria, $tipo_pagamento, $numero_express, $iban, $titular_conta, $nome_item, $descricao_item);
    $stmt->execute();
}

// Apagar Presente
if (isset($_GET['apagar'])) {
    $id_presente = (int)$_GET['apagar'];
    $stmt = $conn->prepare("DELETE FROM presentes_evento WHERE id = ? AND dono_evento_id = ?");
    $stmt->bind_param("ii", $id_presente, $dono_evento_id);
    $stmt->execute();
    header("Location: presentes.php");
    exit;
}

// Listar Presentes do Evento
$stmt = $conn->prepare("SELECT * FROM presentes_evento WHERE dono_evento_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $dono_evento_id);
$stmt->execute();
$presentes = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Presentes</title>
</head>
<body>
    <a href="dashboard.php">← Voltar ao Dashboard</a>
    <h2>Gestão de Presentes</h2>

    <h3>Adicionar Forma de Presentear</h3>
    <form method="POST">
        <input type="hidden" name="acao_adicionar" value="1">
        
        <label>Tipo de Presente:</label><br>
        <select name="categoria" required>
            <option value="transferencia">Transferência / Multicaixa Express</option>
            <option value="fisico">Presente Físico (Sugestão)</option>
        </select><br><br>

        <h4>Se for Transferência / Express:</h4>
        <input type="text" name="tipo_pagamento" placeholder="Ex: Multicaixa Express / IBAN BAI"><br><br>
        <input type="text" name="numero_express" placeholder="Nº Express / Telefone"><br><br>
        <input type="text" name="iban" placeholder="Nº do IBAN"><br><br>
        <input type="text" name="titular_conta" placeholder="Titular da Conta"><br><br>

        <h4>Se for Presente Físico:</h4>
        <input type="text" name="nome_item" placeholder="Ex: Fritadeira Elétrica"><br><br>
        <textarea name="descricao_item" placeholder="Ex: Cor preta ou inox"></textarea><br><br>

        <button type="submit">Adicionar à Lista</button>
    </form>

    <hr>
    <h3>Presentes Cadastrados</h3>
    <table border="1" cellpadding="8">
        <tr>
            <th>Categoria</th>
            <th>Detalhes</th>
            <th>Ação</th>
        </tr>
        <?php while ($p = $presentes->fetch_assoc()): ?>
        <tr>
            <td><?php echo strtoupper($p['categoria']); ?></td>
            <td>
                <?php if ($p['categoria'] == 'transferencia'): ?>
                    <strong><?php echo htmlspecialchars($p['tipo_pagamento']); ?></strong><br>
                    Express: <?php echo htmlspecialchars($p['numero_express']); ?><br>
                    IBAN: <?php echo htmlspecialchars($p['iban']); ?><br>
                    Titular: <?php echo htmlspecialchars($p['titular_conta']); ?>
                <?php else: ?>
                    <strong><?php echo htmlspecialchars($p['nome_item']); ?></strong><br>
                    <?php echo htmlspecialchars($p['descricao_item']); ?>
                <?php endif; ?>
            </td>
            <td>
                <a href="presentes.php?apagar=<?php echo $p['id']; ?>" onclick="return confirm('Tem certeza?');">Apagar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>