<?php
require "../bd/connect.php";
session_start();

if (!isset($_SESSION['user'])) {
    die(json_encode(['error' => 'Acesso não autorizado']));
}

if (!isset($_GET['task_id'])) {
    die(json_encode(['error' => 'ID da tarefa não fornecido']));
}

$task_id = intval($_GET['task_id']);
$user_id = $_SESSION['user']['User_ID'];

// 1. Get basic task info
$sql = "SELECT t.*, u.User_Name as responsible_name 
        FROM tarefa t
        LEFT JOIN utilizadores u ON t.User_Responsável = u.User_ID
        WHERE t.ID_Tarefa = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $task_id);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();

if (!$task) {
    die(json_encode(['error' => 'Tarefa não encontrada']));
}

// 2. Get team members
$team_members = [];
$team_sql = "SELECT u.User_ID, u.User_Name, u.Email 
             FROM equipa_tarefa et
             JOIN utilizadores u ON et.User_ID = u.User_ID
             WHERE et.ID_Tarefa = ?";
$team_stmt = $conn->prepare($team_sql);
$team_stmt->bind_param("i", $task_id);
$team_stmt->execute();
$team_result = $team_stmt->get_result();
while ($member = $team_result->fetch_assoc()) {
    $team_members[] = $member;
}

// 3. Get current status
$status_sql = "SELECT e.ID_Estado, e.Nome_Estado 
               FROM estado_tarefa et
               JOIN estado e ON et.ID_Estado = e.ID_Estado
               WHERE et.ID_Tarefa = ?
               ORDER BY et.Data_Estado DESC
               LIMIT 1";
$status_stmt = $conn->prepare($status_sql);
$status_stmt->bind_param("i", $task_id);
$status_stmt->execute();
$status_result = $status_stmt->get_result();
$current_status = $status_result->fetch_assoc() ?? ['ID_Estado' => 0, 'Nome_Estado' => 'Não definido'];

// 4. Get attachments
$attachments = [];
$attach_sql = "SELECT 
                 a.ID_Anexo as id,
                 a.Título as title, 
                 a.Descrição as description, 
                 a.Link_Anexo as link,
                 a.Data_Anexo as date_added,
                 u.User_Name as user_name
               FROM anexos_tarefa a
               LEFT JOIN utilizadores u ON a.User_ID = u.User_ID
               WHERE a.ID_Tarefa = ?
               ORDER BY a.Data_Anexo ASC";
$attach_stmt = $conn->prepare($attach_sql);
$attach_stmt->bind_param("i", $task_id);
$attach_stmt->execute();
$attach_result = $attach_stmt->get_result();
while ($row = $attach_result->fetch_assoc()) {
    $attachments[] = $row;
}

// 5. Get comments
$comments = [];
$comment_sql = "SELECT 
                  c.ID_Comentario as id,
                  c.Comentario as text,
                  c.Data_Comentario as date,
                  u.User_ID,
                  u.User_Name as author
                FROM comentarios_tarefa c
                JOIN utilizadores u ON c.User_ID = u.User_ID
                WHERE c.ID_Tarefa = ?
                ORDER BY c.Data_Comentario DESC";
$comment_stmt = $conn->prepare($comment_sql);
$comment_stmt->bind_param("i", $task_id);
$comment_stmt->execute();
$comment_result = $comment_stmt->get_result();
while ($row = $comment_result->fetch_assoc()) {
    $comments[] = $row;
}

// 6. Get project name
$project_sql = "SELECT Projeto_Name FROM projeto WHERE Projeto_ID = ?";
$project_stmt = $conn->prepare($project_sql);
$project_stmt->bind_param("i", $task['Projeto_ID']);
$project_stmt->execute();
$project_result = $project_stmt->get_result();
$project_name = $project_result->fetch_assoc()['Projeto_Name'] ?? 'Projeto não encontrado';

// 7. Check if current user is responsible
$is_responsible = ($task['User_Responsável'] == $user_id);

// Prepare final response
$response = [
    'success' => true,
    'data' => [
        'id' => $task['ID_Tarefa'],
        'name' => $task['Tarefa_Name'],
        'description' => $task['Descrição'],
        'responsible' => $task['responsible_name'],
        'responsible_id' => $task['User_Responsável'],
        'start_date' => $task['Data_Início'],
        'end_date' => $task['Data_Fim'],
        'project_name' => $project_name,
        'project_id' => $task['Projeto_ID'],
        'status' => $current_status['Nome_Estado'],
        'status_id' => $current_status['ID_Estado'],
        'is_responsible' => $is_responsible
    ],
    'team_members' => $team_members,
    'attachments' => $attachments,
    'comments' => $comments
];

header('Content-Type: application/json');
echo json_encode($response);
?>