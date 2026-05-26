<?php
session_start();
require_once '../bd/connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método não permitido']);
    exit();
}

// Corrigindo o acesso ao user_id da sessão
$user_id = $_SESSION['user']['User_ID'] ?? null; // Assumindo que User_ID está no array
if (!$user_id) {
    echo json_encode(['success' => false, 'error' => 'Utilizador não logado']);
    exit();
}

$response = ['success' => false, 'error' => ''];

try {
    $username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Update username and email
    if (!empty($username)) {
        $query = "UPDATE utilizadores SET User_Name = '$username', Email = '$email' WHERE User_ID = '$user_id'";
        $result = mysqli_query($conn, $query);
        
        if (!$result) {
            throw new Exception('Erro ao atualizar dados do utilizador: ' . mysqli_error($conn));
        }
        
        // Atualiza os dados na sessão
        $_SESSION['user']['User_Name'] = $username;
        $_SESSION['user']['Email'] = $email;
        
        $response['user'] = ['User_Name' => $username, 'Email' => $email];
    }

    // Update password if old password is provided
    if (!empty($old_password)) {
        if (empty($new_password)) {
            throw new Exception('Nova senha não pode estar vazia');
        }
        
        if (empty($confirm_password)) {
            throw new Exception('Confirmação de senha não pode estar vazia');
        }
        
        if ($new_password !== $confirm_password) {
            throw new Exception('As senhas não coincidem');
        }

        // Verify current password
        $query = "SELECT Senha FROM utilizadores WHERE User_ID = '$user_id'";
        $result = mysqli_query($conn, $query);
        
        if (!$result) {
            throw new Exception('Erro na consulta: ' . mysqli_error($conn));
        }
        
        $user = mysqli_fetch_assoc($result);
        
        if (!$user) {
            throw new Exception('Utilizador não encontrado');
        }
        
        $current_password_hash = $user['Senha'];
        $old_password_hash = sha1($old_password);
        
        if ($current_password_hash !== $old_password_hash) {
            throw new Exception('Senha atual incorreta');
        }
        
        // Validação da nova senha
        if (strlen($new_password) < 8 || 
            !preg_match('/[A-Z]/', $new_password) || 
            !preg_match('/[0-9]/', $new_password) || 
            !preg_match('/[^A-Za-z0-9]/', $new_password)) {
            throw new Exception('A nova senha deve ter: 8+ caracteres, 1 maiúscula, 1 número e 1 especial');
        }
        
        // Update password
        $new_password_hash = sha1($new_password);
        $query = "UPDATE utilizadores SET Senha = '$new_password_hash' WHERE User_ID = '$user_id'";
        $result = mysqli_query($conn, $query);
        
        if (!$result) {
            throw new Exception('Erro ao atualizar senha: ' . mysqli_error($conn));
        }
    }

    $response['success'] = true;
    $response['message'] = 'Configurações atualizadas com sucesso!';
    
} catch (Exception $e) {
    $response['error'] = $e->getMessage();
}

echo json_encode($response);
?>