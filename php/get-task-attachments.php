<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

if (!isset($_GET['task_id'])) {
    echo json_encode(['success' => false, 'error' => 'ID da tarefa não fornecido']);
    exit;
}

$task_id = intval($_GET['task_id']);

try {
    $sql = "SELECT a.*, u.User_Name 
            FROM anexos_tarefa a
            JOIN utilizadores u ON a.User_ID = u.User_ID
            WHERE a.ID_Tarefa = ?
            ORDER BY a.Data_Anexo DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $task_id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $attachments = $result->fetch_all(MYSQLI_ASSOC);
    
    echo json_encode([
        'success' => true,
        'attachments' => $attachments
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>