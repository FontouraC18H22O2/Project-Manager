<?php
require_once "../bd/connect.php";
require_once "../php/mail_config.php";
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Não autenticado']);
    exit;
}

if (!isset($_POST['task_id']) || !isset($_POST['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Dados incompletos']);
    exit;
}

$task_id = intval($_POST['task_id']);
$user_id = intval($_POST['user_id']);

try {
    // Verificar conexão com o banco de dados
    if (!$conn) {
        throw new Exception("Falha na conexão com o base de dados");
    }

    // Verificar se o usuário atual é o responsável pela tarefa ou gerente do projeto
    $check_sql = "SELECT t.User_Responsável, t.Tarefa_Name AS task_name, 
                 p.Projeto_Name AS project_name, 
                 u.User_Name AS responsible_name,
                 p.User_Responsável AS project_manager_id
                 FROM tarefa t
                 JOIN projeto p ON t.Projeto_ID = p.Projeto_ID
                 JOIN utilizadores u ON t.User_Responsável = u.User_ID
                 WHERE t.ID_Tarefa = ?";
    
    $check_stmt = $conn->prepare($check_sql);
    if (!$check_stmt) {
        throw new Exception("Erro na preparação da consulta: " . $conn->error);
    }
    
    $check_stmt->bind_param("i", $task_id);
    if (!$check_stmt->execute()) {
        throw new Exception("Erro ao executar consulta: " . $check_stmt->error);
    }
    
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        throw new Exception("Tarefa não encontrada");
    }
    
    $task = $check_result->fetch_assoc();
    
    // Verificar se o usuário é o responsável pela tarefa OU gerente do projeto
    if ($task['User_Responsável'] != $_SESSION['user']['User_ID'] && 
        $task['project_manager_id'] != $_SESSION['user']['User_ID']) {
        throw new Exception("Apenas o responsável pela tarefa ou o gerente do projeto podem adicionar membros");
    }
    
    // Verificar se o utilizador já está na tarefa
    $check_member_sql = "SELECT * FROM equipa_tarefa WHERE ID_Tarefa = ? AND User_ID = ?";
    $check_member_stmt = $conn->prepare($check_member_sql);
    if (!$check_member_stmt) {
        throw new Exception("Erro na preparação da consulta: " . $conn->error);
    }
    
    $check_member_stmt->bind_param("ii", $task_id, $user_id);
    if (!$check_member_stmt->execute()) {
        throw new Exception("Erro ao executar consulta: " . $check_member_stmt->error);
    }
    
    $check_member_result = $check_member_stmt->get_result();
    
    if ($check_member_result->num_rows > 0) {
        throw new Exception("Este utilizador já está na equipa da tarefa");
    }
    
    // Obter informações do usuário que será adicionado
    $user_sql = "SELECT Email, User_Name FROM utilizadores WHERE User_ID = ?";
    $user_stmt = $conn->prepare($user_sql);
    if (!$user_stmt) {
        throw new Exception("Erro na preparação da consulta: " . $conn->error);
    }
    
    $user_stmt->bind_param("i", $user_id);
    if (!$user_stmt->execute()) {
        throw new Exception("Erro ao executar consulta: " . $user_stmt->error);
    }
    
    $user_result = $user_stmt->get_result();
    
    if ($user_result->num_rows === 0) {
        throw new Exception("Utilizador não encontrado");
    }
    
    $user = $user_result->fetch_assoc();
    $user_email = $user['Email'];
    $user_name = $user['User_Name'];
    
    // Inserir o membro na equipa da tarefa
    $insert_sql = "INSERT INTO equipa_tarefa (ID_Tarefa, User_ID) VALUES (?, ?)";
    $insert_stmt = $conn->prepare($insert_sql);
    if (!$insert_stmt) {
        throw new Exception("Erro na preparação da consulta: " . $conn->error);
    }
    
    $insert_stmt->bind_param("ii", $task_id, $user_id);
    if (!$insert_stmt->execute()) {
        throw new Exception("Erro ao executar consulta: " . $insert_stmt->error);
    }
    
    // Enviar e-mail de notificação
    $emailSent = sendTaskNotificationEmail(
        $user_email,
        $user_name,
        $task['task_name'],
        $task['project_name'],
        $task['responsible_name']
    );
    
    $response = [
        'success' => true,
        'message' => 'Membro adicionado com sucesso à equipa da tarefa'
    ];
    
    if (!$emailSent) {
        $response['warning'] = 'Membro adicionado, mas o e-mail de notificação não pôde ser enviado';
    }
    
    echo json_encode($response);
    
} catch (Exception $e) {
    error_log("Erro em add_task_member.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}