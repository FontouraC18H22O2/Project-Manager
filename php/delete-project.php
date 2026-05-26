<?php
header('Content-Type: application/json');
require_once '../bd/connect.php';

session_start();

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Não autenticado']);
    exit;
}

$projectId = isset($_POST['project_id']) ? intval($_POST['project_id']) : 0;

if ($projectId <= 0) {
    echo json_encode(['success' => false, 'error' => 'ID do projeto inválido']);
    exit;
}

try {
    // Verifica se o projeto existe
    $stmt = $conn->prepare("SELECT Projeto_ID FROM projeto WHERE Projeto_ID = ?");
    $stmt->bind_param("i", $projectId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Projeto não encontrado']);
        exit;
    }
    
    $userId = $_SESSION['user']['User_ID'];
    
    // Atualiza o estado do projeto para "Eliminado" (ID = 3)
    $stmt = $conn->prepare("UPDATE estado_projeto SET ID_Estado = 3, Data_Estado = NOW(), User_ID = ? WHERE Projeto_ID = ?");
    $stmt->bind_param("ii", $userId, $projectId);
    $stmt->execute();
    
    // Verifica se alguma linha foi afetada
    if ($stmt->affected_rows === 0) {
        // Se nenhuma linha foi afetada, insere um novo registro
        $stmt = $conn->prepare("INSERT INTO estado_projeto (Projeto_ID, ID_Estado, Data_Estado, User_ID) VALUES (?, 3, NOW(), ?)");
        $stmt->bind_param("ii", $projectId, $userId);
        $stmt->execute();
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Projeto marcado como eliminado',
        'redirect' => 'index.php'
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Erro na base de dados: ' . $e->getMessage()]);
}   