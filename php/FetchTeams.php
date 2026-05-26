<?php
require "../bd/connect.php";

header('Content-Type: application/json');

try {
    $query = "SELECT equipa_id, nome_equipa FROM equipa";
    $result = $conn->query($query);
    
    $teams = [];
    while ($row = $result->fetch_assoc()) {
        $teams[] = $row;
    }
    
    echo json_encode($teams);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>