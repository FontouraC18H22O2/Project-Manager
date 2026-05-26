<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit();
}

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Não autenticado']);
    exit();
}

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit();
}

$conn->begin_transaction();

try {
    // Validação dos campos obrigatórios
    $required = ['name', 'description', 'start_date', 'end_date', 'priority_id', 'state_id'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            throw new Exception("O campo $field é obrigatório");
        }
    }

    // 1. Criar projeto
    $query = "INSERT INTO projeto (Projeto_Name, Descrição, User_Responsável, Data_Início, Data_Fim) 
              VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        throw new Exception("Erro na preparação (projeto): " . $conn->error);
    }

    $stmt->bind_param(
        "ssiss",
        $data['name'],
        $data['description'],
        $_SESSION['user']['User_ID'],
        $data['start_date'],
        $data['end_date']
    );

    if (!$stmt->execute()) {
        throw new Exception("Erro ao criar projeto: " . $stmt->error);
    }

    $projectId = $conn->insert_id;

    // 2. Criar estrutura de pastas simplificada
    $basePath = "../docs/Projetos/";
    $projectFolderName = "P_" . $projectId; // Apenas o ID do projeto com prefixo P_
    $projectPath = $basePath . $projectFolderName;

    // Criar pasta principal do projeto
    if (!file_exists($projectPath) ){
        if (!mkdir($projectPath, 0777, true)) {
            throw new Exception("Não foi possível criar a pasta do projeto");
        }
        
        // Criar apenas a subpasta Anexos
        $anexosPath = $projectPath . "/Anexos";
        if (!mkdir($anexosPath, 0777)) {
            throw new Exception("Não foi possível criar a pasta Anexos");
        }
    }

    // 3. Definir prioridade
    $query = "INSERT INTO prioridade_projeto (Projeto_ID, ID_Prioridade, Data_Prioridade, User_ID)
              VALUES (?, ?, NOW(), ?)";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        throw new Exception("Erro na preparação (prioridade): " . $conn->error);
    }

    $stmt->bind_param("iii", $projectId, $data['priority_id'], $_SESSION['user']['User_ID']);

    if (!$stmt->execute()) {
        throw new Exception("Erro ao definir prioridade: " . $stmt->error);
    }

    // 4. Definir estado
    $query = "INSERT INTO estado_projeto (Projeto_ID, ID_Estado, Data_Estado, User_ID)
          VALUES (?, ?, NOW(), ?)";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        throw new Exception("Erro na preparação (estado): " . $conn->error);
    }

    $stmt->bind_param("iii", $projectId, $data['state_id'], $_SESSION['user']['User_ID']);

    if (!$stmt->execute()) {
        throw new Exception("Erro ao definir estado: " . $stmt->error);
    }

    // 5. Associar responsáveis (opcional)
    if (!isset($data['team_id']) || empty($data['team_id'])) {
        $data['team_id'] = [];
    }

    if (!is_array($data['team_id'])) {
        $data['team_id'] = [$data['team_id']];
    }

    // Garantir que o criador está na equipe
    if (!in_array($_SESSION['user']['User_ID'], $data['team_id'])) {
        $data['team_id'][] = $_SESSION['user']['User_ID'];
    }

    foreach ($data['team_id'] as $userId) {
        $userQuery = $conn->prepare("SELECT User_Name FROM utilizadores WHERE User_ID = ?");
        $userQuery->bind_param("i", $userId);
        $userQuery->execute();
        $userResult = $userQuery->get_result();
        $user = $userResult->fetch_assoc();

        if (!$user) {
            throw new Exception("Utilizador ID $userId não encontrado");
        }

        $query = "INSERT INTO equipa_projeto (Projeto_ID, User_ID) VALUES (?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $projectId, $userId);

        if (!$stmt->execute()) {
            throw new Exception("Erro ao associar Utilizador $userId: " . $stmt->error);
        }
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'project_id' => $projectId,
        'message' => 'Projeto criado com sucesso!'
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao criar projeto: ' . $e->getMessage()
    ]);
}
?>