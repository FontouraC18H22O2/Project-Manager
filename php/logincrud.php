<?php
session_start();
require 'connectBD.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        // Query atualizada para a estrutura correta da base de dados
        $query = "SELECT User_ID, User_Name, Senha, Tipo_User FROM utilizadores WHERE Email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verificar primeiro o estado do utilizador
            if ($user['Tipo_User'] == 3) { // 3 = Novo
                echo json_encode(["success" => false, "message" => "A sua conta ainda não foi aprovada. Por favor, aguarde."]);
                exit();
            }
            
            if ($user['Tipo_User'] == 2) { // 2 = Desativado
                echo json_encode(["success" => false, "message" => "A sua conta está desativada. Contacte o administrador."]);
                exit();
            }
            
            // Verificar password em SHA1 (como está na base de dados)
            $hashedInputPassword = sha1($password);
            if ($hashedInputPassword === $user['Senha']) {
                $_SESSION['user_id'] = $user['User_ID'];
                $_SESSION['username'] = $user['User_Name'];
                $_SESSION['user_type'] = $user['Tipo_User'];
                echo json_encode(["success" => true, "message" => "Login realizado com sucesso!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Password ou Email errados"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Password ou Email errados"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Preencha todos os campos."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Método inválido."]);
}
?>