<?php
header('Content-Type: application/json');
require_once '../bd/connect.php'; // Ajuste o caminho conforme necessário
session_start();

$response = ['success' => false, 'error' => ''];

try {
    // Verificar autenticação
    if (!isset($_SESSION['user'])) {
        throw new Exception('Não autenticado');
    }

    // Verificar se os dados foram recebidos
    if (!isset($_POST['user_id']) || !isset($_POST['task_id'])) {
        throw new Exception('Dados incompletos - user_id e task_id são obrigatórios');
    }

    $userId = (int)$_POST['user_id'];
    $taskId = (int)$_POST['task_id'];
    $currentUserId = $_SESSION['user']['User_ID'];

    // Verificar conexão com o banco de dados
    if (!$conn) {
        throw new Exception('Falha na conexão com o banco de dados');
    }

    // Verificar permissões (responsável pela tarefa ou gerente do projeto)
    $checkPermissionSql = "SELECT t.User_Responsável, p.User_Responsável AS project_manager 
                          FROM tarefa t
                          JOIN projeto p ON t.Projeto_ID = p.Projeto_ID
                          WHERE t.ID_Tarefa = ?";
    $stmtCheck = $conn->prepare($checkPermissionSql);
    
    if ($stmtCheck === false) {
        throw new Exception('Falha ao preparar a verificação de permissão: ' . $conn->error);
    }

    $stmtCheck->bind_param("i", $taskId);
    if (!$stmtCheck->execute()) {
        throw new Exception('Erro ao verificar permissões: ' . $stmtCheck->error);
    }

    $permissionResult = $stmtCheck->get_result();
    if ($permissionResult->num_rows === 0) {
        throw new Exception('Tarefa não encontrada');
    }

    $permissionData = $permissionResult->fetch_assoc();
    $stmtCheck->close();

    // Verificar se o usuário atual tem permissão
    if ($permissionData['User_Responsável'] != $currentUserId && 
        $permissionData['project_manager'] != $currentUserId) {
        throw new Exception('Apenas o responsável pela tarefa ou o gerente do projeto podem remover membros');
    }

    // Verificar se o usuário não é o responsável pela tarefa
    if ($permissionData['User_Responsável'] == $userId) {
        throw new Exception('Não é possível remover o responsável pela tarefa');
    }

    // Preparar a declaração SQL para remover da tabela equipa_tarefa
    $sql = "DELETE FROM equipa_tarefa WHERE User_ID = ? AND ID_Tarefa = ?";
    $stmt = $conn->prepare($sql);

    // Verificar se a preparação foi bem-sucedida
    if ($stmt === false) {
        throw new Exception('Falha ao preparar a consulta: ' . $conn->error);
    }

    // Vincular parâmetros e executar
    $stmt->bind_param("ii", $userId, $taskId);
    $executed = $stmt->execute();

    if (!$executed) {
        throw new Exception('Erro ao executar a consulta: ' . $stmt->error);
    }

    // Verificar se alguma linha foi afetada
    if ($stmt->affected_rows > 0) {
        $response = [
            'success' => true,
            'message' => 'Membro removido da tarefa com sucesso'
        ];
    } else {
        $response = [
            'success' => false,
            'error' => 'Nenhum membro foi removido (o membro pode não existir na equipe da tarefa)'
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