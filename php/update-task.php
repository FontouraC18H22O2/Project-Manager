<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

// Verificar se o usuário está logado
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Não autenticado']);
    exit;
}

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método não permitido']);
    exit;
}

// Ler o input JSON se estiver recebendo como JSON
$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    // Se não for JSON, usar POST normal
    $input = $_POST;
}

// Validar dados recebidos
if (!isset($input['task_id']) || !is_numeric($input['task_id'])) {
    echo json_encode(['success' => false, 'error' => 'ID da tarefa inválido']);
    exit;
}

$task_id = intval($input['task_id']);

try {
    // Primeiro verificar se o usuário tem permissão para editar esta tarefa
    $check_sql = "SELECT User_Responsável FROM tarefa WHERE ID_Tarefa = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $task_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Tarefa não encontrada']);
        exit;
    }
    
    $task = $check_result->fetch_assoc();
    
    // Verificar se o usuário é o responsável pela tarefa
    if ($task['User_Responsável'] != $_SESSION['user']['User_ID']) {
        echo json_encode(['success' => false, 'error' => 'Não autorizado']);
        exit;
    }
    
    // Preparar os dados para atualização
    $name = isset($input['name']) ? trim($input['name']) : null;
    $description = isset($input['description']) ? trim($input['description']) : null;
    $start_date = isset($input['start_date']) ? $input['start_date'] : null;
    $end_date = isset($input['end_date']) ? $input['end_date'] : null;
    $status = isset($input['status']) ? intval($input['status']) : null;
    
    // Validar campos obrigatórios
    if (empty($name) || empty($start_date) || empty($end_date)) {
        echo json_encode(['success' => false, 'error' => 'Todos os campos são obrigatórios']);
        exit;
    }
    
    // Validar datas
    if (strtotime($start_date) > strtotime($end_date)) {
        echo json_encode(['success' => false, 'error' => 'Data de início não pode ser após a data de término']);
        exit;
    }
    
    // Atualizar a tarefa
    $update_sql = "UPDATE tarefa SET 
                  Tarefa_Name = ?,
                  Descrição = ?,
                  Data_Início = ?,
                  Data_Fim = ?
                  WHERE ID_Tarefa = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssi", $name, $description, $start_date, $end_date, $task_id);
    $update_stmt->execute();
    
    // Se o status foi alterado, atualizar na tabela estado_tarefa
    if ($status !== null) {
        // Primeiro verificar se já existe um registro para esta tarefa
        $check_status_sql = "SELECT * FROM estado_tarefa WHERE ID_Tarefa = ? ORDER BY Data_Estado DESC LIMIT 1";
        $check_status_stmt = $conn->prepare($check_status_sql);
        $check_status_stmt->bind_param("i", $task_id);
        $check_status_stmt->execute();
        $check_status_result = $check_status_stmt->get_result();
        
        $current_date = date('Y-m-d H:i:s');
        
        if ($check_status_result->num_rows > 0) {
            $current_status = $check_status_result->fetch_assoc();
            if ($current_status['ID_Estado'] != $status) {
                // Status foi alterado, inserir novo registro
                $insert_status_sql = "INSERT INTO estado_tarefa (ID_Tarefa, ID_Estado, Data_Estado, User_ID) 
                                     VALUES (?, ?, ?, ?)";
                $insert_status_stmt = $conn->prepare($insert_status_sql);
                $insert_status_stmt->bind_param("iisi", $task_id, $status, $current_date, $_SESSION['user']['User_ID']);
                $insert_status_stmt->execute();
            }
        } else {
            // Não existe registro de status, inserir novo
            $insert_status_sql = "INSERT INTO estado_tarefa (ID_Tarefa, ID_Estado, Data_Estado, User_ID) 
                                 VALUES (?, ?, ?, ?)";
            $insert_status_stmt = $conn->prepare($insert_status_sql);
            $insert_status_stmt->bind_param("iisi", $task_id, $status, $current_date, $_SESSION['user']['User_ID']);
            $insert_status_stmt->execute();
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Tarefa atualizada com sucesso']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>