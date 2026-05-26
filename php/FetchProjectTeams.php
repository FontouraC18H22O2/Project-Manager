<?php
require "../bd/connect.php";

header('Content-Type: application/json');

if (!isset($_GET['project_id'])) {
    echo json_encode(['success' => false, 'error' => 'ID do projeto não especificado']);
    exit;
}

$projectId = (int) $_GET['project_id'];

try {
    $query = "SELECT e.equipa_id, e.nome_equipa 
              FROM equipa_projeto ep
              JOIN equipa e ON ep.equipa = e.nome_equipa
              WHERE ep.Projeto_ID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $projectId);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $teams = [];
    
    while ($row = $result->fetch_assoc()) {
        $teams[] = $row;
    }
    
    echo json_encode($teams);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>