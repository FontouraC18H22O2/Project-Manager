<?php
session_start();
require "../bd/connect.php";

try {
    $sql = "SELECT User_ID as id, User_Name as name FROM utilizadores";
    $result = $conn->query($sql);
    
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    
    echo json_encode($users);
} catch (Exception $e) {
    echo json_encode([
        'error' => 'Erro ao carregar usuários: ' . $e->getMessage()
    ]);
}
?>