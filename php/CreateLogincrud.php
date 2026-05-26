<?php
include("../bd/connect.php"); // Caminho ajustado para a conexão

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];
    
    // Validações (mantidas do seu código original)
    if (empty($username)) {
        $errors[] = "O nome de utilizador é obrigatório.";
    } elseif (strlen($username) < 3) {
        $errors[] = "O nome de utilizador deve ter pelo menos 3 caracteres.";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Por favor insira um email válido.";
    } else {
        $stmt = $conn->prepare("SELECT User_ID FROM utilizadores WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $errors[] = "Este email já está registado.";
        }
    }
    
    if (strlen($password) < 8) {
        $errors[] = "A password deve ter pelo menos 8 caracteres.";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $errors[] = "A password deve conter pelo menos uma letra maiúscula.";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $errors[] = "A password deve conter pelo menos um número.";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "As passwords não coincidem.";
    }

    if (empty($errors)) {
        // Usar SHA1 para consistência com o login.php
        $hashed_password = sha1($password);
        
        $stmt = $conn->prepare("INSERT INTO utilizadores (User_Name, Email, Senha) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Registo realizado com sucesso!';
            $response['redirect'] = '../index.php?register=success'; // Redireciona para o index
        } else {
            $response['message'] = "Erro ao registar. Por favor tente novamente.";
        }
    } else {
        $response['message'] = implode('<br>', $errors);
    }
} else {
    $response['message'] = 'Método de requisição inválido';
}

echo json_encode($response);
?>