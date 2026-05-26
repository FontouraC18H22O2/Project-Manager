<?php
header('Content-Type: application/json');
require_once '../bd/connect.php';

session_start();

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Não autenticado']);
    exit;
}

// Recebe o ID via POST padrão
$taskId = isset($_POST['task_id']) ? intval($_POST['task_id']) : 0;

if ($taskId <= 0) {
    echo json_encode(['success' => false, 'error' => 'ID da tarefa inválido']);
    exit;
}

try {
    // Verifica se a tarefa existe e obtém o project_id
    $stmt = $conn->prepare("SELECT Projeto_ID FROM tarefa WHERE ID_Tarefa = ?");
    $stmt->bind_param("i", $taskId);
    $stmt->execute();
    $result = $stmt->get_result();
    $task = $result->fetch_assoc();
    
    if (!$task) {
        echo json_encode(['success' => false, 'error' => 'Tarefa não encontrada']);
        exit;
    }
    
    $projectId = $task['Projeto_ID'];
    $userId = $_SESSION['user']['User_ID'];
    
    // Primeiro tenta atualizar o estado existente
    $stmt = $conn->prepare("UPDATE estado_tarefa SET ID_Estado = 3, Data_Estado = NOW(), User_ID = ? WHERE ID_Tarefa = ?");
    $stmt->bind_param("ii", $userId, $taskId);
    $stmt->execute();
    
    // Se nenhuma linha foi afetada (não existia registro), insere um novo
    if ($stmt->affected_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO estado_tarefa (ID_Tarefa, ID_Estado, Data_Estado, User_ID) VALUES (?, 3, NOW(), ?)");
        $stmt->bind_param("ii", $taskId, $userId);
        $stmt->execute();
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Tarefa marcada como eliminada',
        'project_id' => $projectId
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Erro na base de dados: ' . $e->getMessage()]);
}