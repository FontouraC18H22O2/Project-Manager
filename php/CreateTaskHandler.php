<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Não autenticado']);
    exit();
}




$data = json_decode(file_get_contents('php://input'), true);
$projectId = intval($data['project_id']);
$taskName = $data['name'];
$description = $data['description'];
$startDate = $data['start_date'];
$endDate = $data['end_date'];
$responsibleId = isset($data['responsible_id']) ? intval($data['responsible_id']) : $_SESSION['user']['User_ID'];
$statusId = intval($data['status_id']);
$userId = $_SESSION['user']['User_ID'];



// Verificar se a tarefa já existe
$checkSql = "SELECT ID_Tarefa FROM tarefa 
             WHERE Projeto_ID = ? AND Tarefa_Name = ? AND Data_Início = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param("iss", $projectId, $taskName, $startDate);
$checkStmt->execute();
if ($checkStmt->get_result()->num_rows > 0) {
    throw new Exception("Esta tarefa já existe no projeto");
}
try {
    $conn->begin_transaction();

    // 1. Criar a tarefa
    $query = "INSERT INTO tarefa (Projeto_ID, Tarefa_Name, Descrição, User_Responsável, Data_Início, Data_Fim) 
              VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ississ", $projectId, $taskName, $description, $responsibleId, $startDate, $endDate);
    $stmt->execute();
    $taskId = $conn->insert_id;

    // 2. Associar o responsável à tarefa
    $query = "INSERT INTO equipa_tarefa (ID_Tarefa, User_ID) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $taskId, $responsibleId);
    $stmt->execute();

    // 3. Definir estado da tarefa
    $query = "INSERT INTO estado_tarefa (ID_Tarefa, ID_Estado, Data_Estado, User_ID) 
              VALUES (?, ?, NOW(), ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iii", $taskId, $statusId, $userId);
    $stmt->execute();

    // 4. Criar pasta para a tarefa (simplificada)
    $basePath = "../docs/Projetos/";
    $projectFolder = $basePath . "P_" . $projectId; // Pasta do projeto

    if (file_exists($projectFolder)) {
        $taskFolderName = "T_" . $taskId; // Pasta da tarefa com prefixo T_
        $taskPath = $projectFolder . "/" . $taskFolderName;

        if (!file_exists($taskPath)) {
            if (!mkdir($taskPath, 0777, true)) {
                throw new Exception("Não foi possível criar a pasta da tarefa");
            }

            // Criar apenas a subpasta Anexos
            $anexosPath = $taskPath . "/Anexos";
            if (!mkdir($anexosPath, 0777)) {
                throw new Exception("Não foi possível criar a pasta Anexos da tarefa");
            }
        }
    } else {
        // Se a pasta do projeto não existir, apenas registamos um aviso (não é erro crítico)
        error_log("Atenção: Pasta do projeto P_$projectId não encontrada para criar tarefa T_$taskId");
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'task_id' => $taskId,
        'message' => 'Tarefa criada com sucesso'
        // Não retornamos o caminho da pasta pois não é necessário no frontend
    ]);
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao criar tarefa: ' . $e->getMessage(),
        'error_details' => $conn->error
    ]);
}
?>