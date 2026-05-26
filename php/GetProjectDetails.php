<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
header('Content-Type: application/json');

try {
    require "../bd/connect.php";
    
    if (!isset($_GET['id'])) {
        echo json_encode(['success' => false, 'error' => 'ID do projeto não especificado']);
        exit;
    }
    
    $projectId = (int) $_GET['id'];
    
    // Busca dados básicos do projeto
    $stmt = $conn->prepare("SELECT Projeto_Name as name, Descrição as description, 
                           Data_Início as start_date, Data_Fim as end_date, User_Responsável
                           FROM projeto WHERE Projeto_ID = ?");
    
    if ($stmt === false) {
        throw new Exception("Erro na preparação da query: " . $conn->error);
    }
    
    $stmt->bind_param("i", $projectId);
    $stmt->execute();
    $project = $stmt->get_result()->fetch_assoc();
    
    if (!$project) {
        echo json_encode(['success' => false, 'error' => 'Projeto não encontrado']);
        exit;
    }
    
    // Buscar responsável
    $responsible = 'Não definido';
    if ($project['User_Responsável']) {
        $stmt = $conn->prepare("SELECT User_Name FROM utilizadores WHERE User_ID = ?");
        if ($stmt !== false) {
            $stmt->bind_param("i", $project['User_Responsável']);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            if ($user) {
                $responsible = $user['User_Name'];
            }
        }
    }
    
    // Buscar prioridade do projeto
    $priority = null;
    $stmt = $conn->prepare("SELECT p.Nome_Prioridade as priority_name, p.Cor_Prioridade as priority_color 
                           FROM prioridade_projeto pp 
                           JOIN prioridade p ON pp.ID_Prioridade = p.ID_Prioridade 
                           WHERE pp.Projeto_ID = ? 
                           ORDER BY pp.Data_Prioridade DESC LIMIT 1");
    if ($stmt !== false) {
        $stmt->bind_param("i", $projectId);
        $stmt->execute();
        $priorityResult = $stmt->get_result()->fetch_assoc();
        if ($priorityResult) {
            $priority = [
                'name' => $priorityResult['priority_name'],
                'color' => $priorityResult['priority_color']
            ];
        }
    }
    
    // Buscar equipe do projeto
    $team = [];
    $stmt = $conn->prepare("SELECT u.User_ID, u.User_Name 
                           FROM equipa_projeto ep 
                           JOIN utilizadores u ON ep.User_ID = u.User_ID 
                           WHERE ep.Projeto_ID = ?");
    if ($stmt !== false) {
        $stmt->bind_param("i", $projectId);
        $stmt->execute();
        $teamResult = $stmt->get_result();
        while ($member = $teamResult->fetch_assoc()) {
            $team[] = [
                'id' => $member['User_ID'],
                'name' => $member['User_Name']
            ];
        }
    }
    
    // Buscar anexos do projeto
    $attachments = [];
    $stmt = $conn->prepare("SELECT Título as title, Descrição as description, Link_Anexo as link, Data_Anexo as date 
                           FROM anexos_projeto 
                           WHERE Projeto_ID = ?");
    if ($stmt !== false) {
        $stmt->bind_param("i", $projectId);
        $stmt->execute();
        $attachmentsResult = $stmt->get_result();
        while ($attachment = $attachmentsResult->fetch_assoc()) {
            // Extrair apenas o nome do arquivo do caminho completo
            $filePath = $attachment['link'];
            $fileName = basename($filePath);
            
            $attachments[] = [
                'title' => $attachment['title'],
                'description' => $attachment['description'],
                'file_name' => $fileName,
                'date' => $attachment['date']
            ];
        }
    }
    
    // Montar resposta final
    $response = [
        'success' => true,
        'data' => [
            'name' => $project['name'] ?: 'Sem nome',
            'description' => $project['description'] ?: 'Sem descrição',
            'responsible' => $responsible,
            'start_date' => $project['start_date'],
            'end_date' => $project['end_date'],
            'priority' => $priority,
            'team' => $team,
            'attachments' => $attachments
        ]
    ];
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Erro: ' . $e->getMessage()
    ]);
}
?>