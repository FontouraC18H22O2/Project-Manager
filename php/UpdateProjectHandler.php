<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

// Verificar se o utilizador está logado
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Não autorizado']);
    exit;
}

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

// Ler os dados do corpo da requisição
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Validar dados
if (empty($data['project_id']) || !is_numeric($data['project_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID do projeto inválido']);
    exit;
}

$project_id = intval($data['project_id']);

// Iniciar transação
$conn->begin_transaction();

try {
    // Atualizar informações básicas do projeto (sem alterar o User_Responsável)
    $stmt = $conn->prepare("UPDATE projeto SET 
                           Projeto_Name = ?, 
                           Descrição = ?, 
                           Data_Início = ?, 
                           Data_Fim = ?
                           WHERE Projeto_ID = ?");
    $stmt->bind_param("ssssi", 
        $data['name'],
        $data['description'],
        $data['start_date'],
        $data['end_date'],
        $project_id
    );
    $stmt->execute();
    
    // Atualizar prioridade
    $check = $conn->prepare("SELECT * FROM prioridade_projeto WHERE Projeto_ID = ?");
    $check->bind_param("i", $project_id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE prioridade_projeto SET 
                               ID_Prioridade = ?, 
                               Data_Prioridade = NOW(), 
                               User_ID = ? 
                               WHERE Projeto_ID = ?");
        $stmt->bind_param("iii", 
            $data['priority_id'],
            $_SESSION['user']['User_ID'],
            $project_id
        );
    } else {
        $stmt = $conn->prepare("INSERT INTO prioridade_projeto 
                               (Projeto_ID, ID_Prioridade, Data_Prioridade, User_ID) 
                               VALUES (?, ?, NOW(), ?)");
        $stmt->bind_param("iii", 
            $project_id,
            $data['priority_id'],
            $_SESSION['user']['User_ID']
        );
    }
    $stmt->execute();

    // Atualizar estado do projeto
    $check = $conn->prepare("SELECT * FROM estado_projeto WHERE Projeto_ID = ?");
    $check->bind_param("i", $project_id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE estado_projeto SET 
                               ID_Estado = ?, 
                               Data_Estado = NOW(), 
                               User_ID = ? 
                               WHERE Projeto_ID = ?");
        $stmt->bind_param("iii", 
            $data['status_id'],
            $_SESSION['user']['User_ID'],
            $project_id
        );
    } else {
        $stmt = $conn->prepare("INSERT INTO estado_projeto 
                               (Projeto_ID, ID_Estado, Data_Estado, User_ID) 
                               VALUES (?, ?, NOW(), ?)");
        $stmt->bind_param("iii", 
            $project_id,
            $data['status_id'],
            $_SESSION['user']['User_ID']
        );
    }
    $stmt->execute();
    
    // Confirmar transação
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => 'Projeto atualizado com sucesso']);
    
} catch (Exception $e) {
    // Reverter em caso de erro
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Erro ao atualizar projeto: ' . $e->getMessage()]);
}
?>