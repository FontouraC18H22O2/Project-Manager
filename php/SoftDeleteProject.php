<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['error' => 'Não autenticado']);
    exit;
}

if (!isset($_POST['project_id']) || !is_numeric($_POST['project_id'])) {
    echo json_encode(['error' => 'ID do projeto inválido']);
    exit;
}

$project_id = intval($_POST['project_id']);

try {
    // Primeiro verifica se o usuário é o gerente do projeto
    $check_sql = "SELECT User_Responsável FROM projeto WHERE Projeto_ID = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $project_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        throw new Exception("Projeto não encontrado");
    }
    
    $project = $check_result->fetch_assoc();
    
    if ($project['User_Responsável'] != $_SESSION['user']['User_ID']) {
        throw new Exception("Apenas o gerente do projeto pode marcar como eliminado");
    }

    // Atualiza o estado do projeto para "Eliminado" (assumindo que o ID do estado eliminado é 5)
    $update_sql = "INSERT INTO estado_projeto (Projeto_ID, ID_Estado, Data_Estado) 
                   VALUES (?, 5, NOW())";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("i", $project_id);
    $update_stmt->execute();

    echo json_encode([
        'success' => true,
        'message' => 'Projeto marcado como eliminado com sucesso'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>