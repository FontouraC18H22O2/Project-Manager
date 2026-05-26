<?php
header('Content-Type: application/json');
require "../bd/connect.php";

// Verifica se o project_id foi recebido
if (!isset($_GET['project_id'])) {
    echo json_encode(['error' => 'ID do projeto não fornecido']);
    exit;
}

$project_id = intval($_GET['project_id']);

// Verifica se o ID é válido
if ($project_id <= 0) {
    echo json_encode(['error' => 'ID do projeto inválido']);
    exit;
}

try {
    // Prepara e executa a consulta
    $sql = "SELECT ID_Tarefa as id, Tarefa_Name as name 
            FROM tarefa 
            WHERE Projeto_ID = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Erro ao preparar a consulta: " . $conn->error);
    }

    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $tasks = [];
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }

    // Verifica se encontrou tarefas
    if (empty($tasks)) {
        echo json_encode(['message' => 'Nenhuma tarefa encontrada']);
    } else {
        echo json_encode($tasks);
    }

} catch (Exception $e) {
    echo json_encode(['error' => 'Erro no servidor: ' . $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    $conn->close();
}
?>