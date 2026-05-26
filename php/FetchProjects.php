<?php
session_start();
require "../bd/connect.php";

if (!isset($_SESSION['user'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Não autenticado']);
    exit();
}

header('Content-Type: application/json');

try {
    $userId = $_SESSION['user']['User_ID'];
    
    // Consulta corrigida
    $query = "SELECT DISTINCT p.Projeto_ID as id, p.Projeto_Name as name, est.ID_Estado as status_id
              FROM projeto p
              LEFT JOIN equipa_projeto ep ON p.Projeto_ID = ep.Projeto_ID
              LEFT JOIN estado_projeto est ON p.Projeto_ID = est.Projeto_ID
              WHERE (p.User_Responsável = ? OR ep.User_ID = ?)
              AND (est.ID_Estado IS NULL OR est.ID_Estado != 3)
              ORDER BY p.Projeto_Name";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Erro na preparação da consulta: " . $conn->error);
    }
    
    $stmt->bind_param("ii", $userId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $projects = [];
    while ($row = $result->fetch_assoc()) {
        $projects[] = $row;
    }
    
    echo json_encode(['success' => true, 'projects' => $projects]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>