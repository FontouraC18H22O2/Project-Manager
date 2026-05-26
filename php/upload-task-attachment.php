<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

// Verificar se o usuário está logado
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Não autenticado']);
    exit;
}

// Validação do project_id
if (!isset($_POST['project_id'])) {
    echo json_encode(['success' => false, 'error' => 'ID do projeto não fornecido']);
    exit;
}

$project_id = intval($_POST['project_id']);
if ($project_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'ID do projeto inválido']);
    exit;
}

// Validar dados do formulário
if (!isset($_POST['task_id']) || !isset($_FILES['attachment_file'])) {
    echo json_encode(['success' => false, 'error' => 'Dados incompletos']);
    exit;
}

$task_id = intval($_POST['task_id']);
$project_id = intval($_POST['project_id']); // Necessário para a estrutura de pastas
$title = trim($_POST['attachment_title'] ?? '');
$description = trim($_POST['attachment_description'] ?? '');
$user_id = $_SESSION['user']['User_ID'];
$user_name = $_SESSION['user']['User_Name'];

// Configurações de upload
$upload_dir = "../docs/Projetos/P_$project_id/T_$task_id/Anexos/";
$max_file_size = 10 * 1024 * 1024; // 10MB
$allowed_types = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif', 'sql', 'txt'];

// Criar diretório se não existir
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

try {
    // Validar arquivo
    $file = $_FILES['attachment_file'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Erro no upload: ' . $file['error']);
    }
    
    if ($file['size'] > $max_file_size) {
        throw new Exception('Tamanho do arquivo excede o limite de 10MB');
    }
    
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_ext, $allowed_types)) {
        throw new Exception('Tipo de arquivo não permitido');
    }
    
    // Gerar nome único para o arquivo
    $file_name = uniqid('anexo_') . '.' . $file_ext;
    $file_path = $upload_dir . $file_name;
    
    // Mover arquivo para o diretório
    if (!move_uploaded_file($file['tmp_name'], $file_path)) {
        throw new Exception('Falha ao salvar arquivo');
    }
    
    // Inserir no banco de dados (ajustado para a estrutura da tabela anexos_tarefa)
    $sql = "INSERT INTO anexos_tarefa 
            (ID_Tarefa, Título, Descrição, Link_Anexo, Data_Anexo, User_ID) 
            VALUES (?, ?, ?, ?, NOW(), ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi", $task_id, $title, $description, $file_path, $user_id);
    $stmt->execute();
    
    // Resposta de sucesso
    echo json_encode([
        'success' => true,
        'message' => 'Anexo inserido com sucesso',
        'file_path' => $file_path,
        'file_name' => $file['name'],
        'user_name' => $user_name
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>