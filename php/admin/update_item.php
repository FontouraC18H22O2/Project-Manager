<?php
require_once '../../bd/connect.php';
header('Content-Type: application/json');

$response = ['success' => false];

$type = $_POST['type'];
$id = $_POST['id'];

if ($type === 'user') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $user_type = intval($_POST['user_type']);
    
    $sql = "UPDATE utilizadores SET 
            User_Name = '$name',
            Email = '$email',
            Tipo_User = $user_type
            WHERE User_ID = $id";
            
    if ($conn->query($sql)) {
        $response = ['success' => true, 'type' => 'user'];
    }
} elseif ($type === 'priority') {
    $name = $conn->real_escape_string($_POST['name']);
    $color = $conn->real_escape_string($_POST['color']);
    
    $sql = "UPDATE prioridade SET 
            Nome_Prioridade = '$name',
            Cor_Prioridade = '$color'
            WHERE ID_Prioridade = $id";
            
    if ($conn->query($sql)) {
        $response = ['success' => true, 'type' => 'priority'];
    } else {
        $response['error'] = $conn->error;
    }
} elseif ($type === 'state') {
    $name = $conn->real_escape_string($_POST['name']);
    
    $sql = "UPDATE estado SET 
            Nome_Estado = '$name'
            WHERE ID_Estado = $id";
            
    if ($conn->query($sql)) {
        $response = ['success' => true, 'type' => 'state'];
    } else {
        $response['error'] = $conn->error;
    }
} elseif ($type === 'usertype') {
    $name = $conn->real_escape_string($_POST['name']);
    
    $sql = "UPDATE tipouser SET 
            Tipo_User = '$name'
            WHERE Tipo_ID = $id";
            
    if ($conn->query($sql)) {
        $response = ['success' => true, 'type' => 'usertype'];
    } else {
        $response['error'] = $conn->error;
    }
}

echo json_encode($response);
?>