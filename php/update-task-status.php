<?php
header('Content-Type: application/json');
require_once '../bd/connect.php';

session_start();

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Não autenticado']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$taskId = isset($input['task_id']) ? intval($input['task_id']) : 0;
$statusName = isset($input['status']) ? $input['status'] : '';

if ($taskId <= 0 || empty($statusName)) {
    echo json_encode(['success' => false, 'error' => 'Dados inválidos']);
    exit;
}

try {
    // Primeiro obtemos o ID do estado "eliminado"
    $stmt = $conn->prepare("SELECT ID_Estado FROM estado WHERE Nome_Estado = ?");
    $stmt->bind_param("s", $statusName);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Estado não encontrado");
    }
    
    $status = $result->fetch_assoc();
    $statusId = $status['ID_Estado'];
    
    // Obtemos o project_id da tarefa para retornar na resposta
    $stmt = $conn->prepare("SELECT Projeto_ID FROM tarefa WHERE ID_Tarefa = ?");
    $stmt->bind_param("i", $taskId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Tarefa não encontrada");
    }
    
    $task = $result->fetch_assoc();
    $projectId = $task['Projeto_ID'];
    
    // Atualizamos ou inserimos o estado da tarefa
    $stmt = $conn->prepare("INSERT INTO estado_tarefa (ID_Tarefa, ID_Estado, Data_Estado) 
                           VALUES (?, ?, NOW())
                           ON DUPLICATE KEY UPDATE 
                           ID_Estado = VALUES(ID_Estado),
                           Data_Estado = VALUES(Data_Estado)");
    $stmt->bind_param("ii", $taskId, $statusId);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Estado da tarefa atualizado com sucesso',
        'project_id' => $projectId
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}