<?php
require_once '../../bd/connect.php';
header('Content-Type: application/json');

$response = ['success' => false];
$type = $_POST['type'];

try {
    if ($type === 'usertype') {
        $name = $conn->real_escape_string($_POST['name']);
        $sql = "INSERT INTO tipouser (Tipo_User) VALUES ('$name')";
    } 
    elseif ($type === 'priority') {
        $name = $conn->real_escape_string($_POST['name']);
        $color = $conn->real_escape_string($_POST['color']);
        $sql = "INSERT INTO prioridade (Nome_Prioridade, Cor_Prioridade) VALUES ('$name', '$color')";
    }
    elseif ($type === 'state') {
        $name = $conn->real_escape_string($_POST['name']);
        $sql = "INSERT INTO estado (Nome_Estado) VALUES ('$name')";
    }

    if ($conn->query($sql)) {
        $response = ['success' => true, 'id' => $conn->insert_id];
    } else {
        $response['error'] = $conn->error;
    }
} catch (Exception $e) {
    $response['error'] = $e->getMessage();
}

echo json_encode($response);
?>