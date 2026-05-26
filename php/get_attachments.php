<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

// Verificar se o ID do projeto foi fornecido
if (!isset($_GET['project_id'])) {
    echo json_encode(['success' => false, 'error' => 'ID do projeto não especificado']);
    exit;
}

$project_id = intval($_GET['project_id']);
$user_id = $_SESSION['user']['User_ID'] ?? null;

try {
    // Consulta para buscar anexos do projeto
    $sql = "SELECT 
                ap.ID_Anexo,
                ap.Título AS titulo,
                ap.Descrição AS descricao,
                ap.Link_Anexo AS caminho_arquivo,
                ap.Data_Anexo AS data_upload,
                u.User_Name AS nome_usuario,
                u.User_ID
            FROM anexos_projeto ap
            JOIN utilizadores u ON ap.User_ID = u.User_ID
            WHERE ap.Projeto_ID = ?
            ORDER BY ap.Data_Anexo DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $attachments = $result->fetch_all(MYSQLI_ASSOC);
    
    // Formatar os dados para resposta
    $formattedAttachments = [];
    foreach ($attachments as $attachment) {
        $formattedAttachments[] = [
            'id' => $attachment['ID_Anexo'],
            'title' => htmlspecialchars($attachment['titulo']),
            'description' => htmlspecialchars($attachment['descricao']),
            'file_path' => $attachment['caminho_arquivo'],
            'upload_date' => date('d/m/Y H:i', strtotime($attachment['data_upload'])),
            'uploaded_by' => htmlspecialchars($attachment['nome_usuario']),
            'is_owner' => ($attachment['User_ID'] == $user_id),
            'file_name' => basename($attachment['caminho_arquivo']),
            'file_type' => pathinfo($attachment['caminho_arquivo'], PATHINFO_EXTENSION),
            'file_size' => file_exists($attachment['caminho_arquivo']) ? 
                          formatFileSize(filesize($attachment['caminho_arquivo'])) : 'N/A'
        ];
    }
    
    echo json_encode([
        'success' => true,
        'attachments' => $formattedAttachments
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'error' => 'Erro ao carregar anexos: ' . $e->getMessage()
    ]);
}

// Função para formatar tamanho de arquivo
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        return $bytes . ' bytes';
    } elseif ($bytes == 1) {
        return '1 byte';
    } else {
        return '0 bytes';
    }
}
?>