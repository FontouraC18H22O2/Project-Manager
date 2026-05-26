<?php
header('Content-Type: application/json');

require_once '../bd/connect.php'; // Ajuste o caminho conforme necessário

$response = ['success' => false, 'error' => ''];

try {
    // Verificar se os dados foram recebidos
    if (!isset($_POST['user_id']) || !isset($_POST['project_id'])) {
        throw new Exception('Dados incompletos - user_id e project_id são obrigatórios');
    }

    $userId = (int)$_POST['user_id'];
    $projectId = (int)$_POST['project_id'];

    // Verificar conexão com o banco de dados
    if (!$conn) {
        throw new Exception('Falha na conexão com o banco de dados');
    }

    // Preparar a declaração SQL usando o nome correto da tabela (equipa_projeto)
    $sql = "DELETE FROM equipa_projeto WHERE User_ID = ? AND Projeto_ID = ?";
    $stmt = $conn->prepare($sql);

    // Verificar se a preparação foi bem-sucedida
    if ($stmt === false) {
        throw new Exception('Falha ao preparar a consulta: ' . $conn->error);
    }

    // Vincular parâmetros e executar
    $stmt->bind_param("ii", $userId, $projectId);
    $executed = $stmt->execute();

    if (!$executed) {
        throw new Exception('Erro ao executar a consulta: ' . $stmt->error);
    }

    // Verificar se alguma linha foi afetada
    if ($stmt->affected_rows > 0) {
        $response = [
            'success' => true,
            'message' => 'Membro removido com sucesso'
        ];
    } else {
        $response = [
            'success' => false,
            'error' => 'Nenhum membro foi removido (o membro pode não existir na equipe)'
        ];
    }

    $stmt->close();
} catch (Exception $e) {
    $response['error'] = $e->getMessage();
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}

echo json_encode($response);
exit;
?>