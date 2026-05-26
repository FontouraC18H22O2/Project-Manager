<?php
session_start();
require "../bd/connect.php";

if (!isset($_SESSION['user'])) {
    echo json_encode(['error' => 'Utilizador não autenticado']);
    exit;
}

$userId = $_SESSION['user']['User_ID'];

// Consulta corrigida com aliases únicos e filtro por estado
$sql = "SELECT t.ID_Tarefa as id, t.Tarefa_Name as name, p.Projeto_Name as project_name, est_tarefa.ID_Estado as status_id
        FROM tarefa t
        LEFT JOIN projeto p ON t.Projeto_ID = p.Projeto_ID
        LEFT JOIN estado_tarefa est_tarefa ON t.ID_Tarefa = est_tarefa.ID_Tarefa
        WHERE (t.User_Responsável = ? OR EXISTS (
            SELECT 1 FROM equipa_tarefa eq_tarefa 
            WHERE eq_tarefa.ID_Tarefa = t.ID_Tarefa AND eq_tarefa.User_ID = ?
        ))
        AND (est_tarefa.ID_Estado IS NULL OR est_tarefa.ID_Estado != 3)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['error' => 'Erro na preparação da consulta: ' . $conn->error]);
    exit;
}

$stmt->bind_param("ii", $userId, $userId);
if (!$stmt->execute()) {
    echo json_encode(['error' => 'Erro na execução da consulta: ' . $stmt->error]);
    exit;
}

$result = $stmt->get_result();
$tasks = [];
while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode($tasks);

$stmt->close();
$conn->close();
?>