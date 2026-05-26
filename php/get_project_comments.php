<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

if (!isset($_GET['project_id'])) {
    echo json_encode(['success' => false, 'error' => 'ID do projeto não especificado']);
    exit;
}

$project_id = intval($_GET['project_id']);

try {
    $sql = "SELECT 
                cp.ID_Comentario,
                cp.Comentario,
                cp.Data_Comentario,
                u.User_Name,
                u.User_ID
            FROM comentarios_projeto cp
            JOIN utilizadores u ON cp.User_ID = u.User_ID
            WHERE cp.Projeto_ID = ?
            ORDER BY cp.Data_Comentario";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $comments = $result->fetch_all(MYSQLI_ASSOC);
    
    $html = '';
    if (count($comments) > 0) {
        foreach ($comments as $comment) {
            $is_current_user = ($comment['User_ID'] == ($_SESSION['user']['User_ID'] ?? null));
            $html .= '
            <div class="mb-1 ' . ($is_current_user ? 'text-end' : '') . '">
                <div class="d-flex ' . ($is_current_user ? 'justify-content-end' : 'justify-content-start') . '">
                    <div class="' . ($is_current_user ? 'bg-light text-black' : 'bg-light') . ' p-2 rounded" style="max-width: 90%;">
                        <small class="d-block fw-bold">' . htmlspecialchars($comment['User_Name']) . '</small>
                        <small class="d-block fw-normal">' . htmlspecialchars($comment['Comentario']) . '</small>
                        <small class="d-block fw-lighter fst-italic">' . date('d/m/Y H:i', strtotime($comment['Data_Comentario'])) . '</small>
                    </div>
                </div>
            </div>';
        }
    } else {
        $html = '<div class="alert alert-info">Nenhum comentário encontrado para este projeto.</div>';
    }
    
    echo json_encode(['success' => true, 'html' => $html]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Erro ao carregar comentários: ' . $e->getMessage()]);
}
?>