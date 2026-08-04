<?php
require_once 'auth.php';
require_once 'config.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo_evento         = $_POST['tipo_evento'];
    $anfitriao1          = trim($_POST['anfitriao1']);
    $anfitriao2          = !empty($_POST['anfitriao2']) ? trim($_POST['anfitriao2']) : NULL;
    $data_evento         = $_POST['data_evento'];
    $local_salao         = trim($_POST['local_salao']);
    $local_igreja        = !empty($_POST['local_igreja']) ? trim($_POST['local_igreja']) : NULL;
    $municipio_provincia = trim($_POST['municipio_provincia']);
    $endereco_detalhado  = trim($_POST['endereco_detalhado']);
    $maps_salao          = trim($_POST['maps_salao']);

    $sql = "UPDATE donos_eventos SET 
            tipo_evento = ?, anfitriao1 = ?, anfitriao2 = ?, data_evento = ?, 
            local_salao = ?, local_igreja = ?, municipio_provincia = ?, 
            endereco_detalhado = ?, maps_salao = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssi", $tipo_evento, $anfitriao1, $anfitriao2, $data_evento, $local_salao, $local_igreja, $municipio_provincia, $endereco_detalhado, $maps_salao, $dono_evento_id);

    if ($stmt->execute()) {
        $msg = "Dados do evento atualizados com sucesso!";
    } else {
        $msg = "Erro ao guardar: " . $conn->error;
    }
}

// Busca dados atuais
$stmt = $conn->prepare("SELECT * FROM donos_eventos WHERE id = ?");
$stmt->bind_param("i", $dono_evento_id);
$stmt->execute();
$evento = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Configurar Evento</title>
</head>
<body>
    <a href="dashboard.php">← Voltar ao Dashboard</a>
    <h2>Informações do Evento</h2>
    <?php if ($msg): ?><p style="color: green;"><?php echo $msg; ?></p><?php endif; ?>

    <form method="POST">
        <label>Tipo de Evento:</label><br>
        <select name="tipo_evento">
            <option value="casamento" <?php echo ($evento['tipo_evento'] == 'casamento') ? 'selected' : ''; ?>>Casamento</option>
            <option value="aniversario" <?php echo ($evento['tipo_evento'] == 'aniversario') ? 'selected' : ''; ?>>Aniversário</option>
            <option value="formatura" <?php echo ($evento['tipo_evento'] == 'formatura') ? 'selected' : ''; ?>>Formatura</option>
            <option value="outro" <?php echo ($evento['tipo_evento'] == 'outro') ? 'selected' : ''; ?>>Outro</option>
        </select><br><br>

        <label>Anfitrião 1 (Ex: Noivo / Aniversariante):</label><br>
        <input type="text" name="anfitriao1" value="<?php echo htmlspecialchars($evento['anfitriao1'] ?? ''); ?>" required><br><br>

        <label>Anfitrião 2 (Ex: Noiva - Opcional):</label><br>
        <input type="text" name="anfitriao2" value="<?php echo htmlspecialchars($evento['anfitriao2'] ?? ''); ?>"><br><br>

        <label>Data e Hora:</label><br>
        <input type="datetime-local" name="data_evento" value="<?php echo isset($evento['data_evento']) ? date('Y-m-d\TH:i', strtotime($evento['data_evento'])) : ''; ?>" required><br><br>

        <label>Local / Salão:</label><br>
        <input type="text" name="local_salao" value="<?php echo htmlspecialchars($evento['local_salao'] ?? ''); ?>" required><br><br>

        <label>Igreja (Opcional):</label><br>
        <input type="text" name="local_igreja" value="<?php echo htmlspecialchars($evento['local_igreja'] ?? ''); ?>"><br><br>

        <label>Município / Província:</label><br>
        <input type="text" name="municipio_provincia" value="<?php echo htmlspecialchars($evento['municipio_provincia'] ?? ''); ?>" required><br><br>

        <label>Endereço Detalhado:</label><br>
        <input type="text" name="endereco_detalhado" value="<?php echo htmlspecialchars($evento['endereco_detalhado'] ?? ''); ?>"><br><br>

        <label>Link Google Maps (Salão):</label><br>
        <input type="url" name="maps_salao" value="<?php echo htmlspecialchars($evento['maps_salao'] ?? ''); ?>"><br><br>

        <button type="submit">Guardar Informações</button>
    </form>
</body>
</html>