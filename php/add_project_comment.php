<?php
session_start();
require "../bd/connect.php";

header('Content-Type: application/json');

try {
    if (!isset($_POST['project_id']) || !isset($_POST['comment_text'])) {
        throw new Exception("Dados incompletos");
    }

    $project_id = intval($_POST['project_id']);
    $comment_text = trim($_POST['comment_text']);
    $user_id = $_SESSION['user']['User_ID'];

    if (empty($comment_text)) {
        throw new Exception("O comentário não pode estar vazio");
    }

    // Inserir no banco de dados
    $stmt = $conn->prepare("INSERT INTO comentarios_projeto (Projeto_ID, User_ID, Comentario) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $project_id, $user_id, $comment_text);
    $stmt->execute();

    // Obter informações do usuário para retornar
    $user_stmt = $conn->prepare("SELECT User_Name FROM utilizadores WHERE User_ID = ?");
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user = $user_result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'user_name' => $user['User_Name'],
        'is_current_user' => true,
        'comment_text' => $comment_text
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>