<?php
session_start();
require "../bd/connect.php";

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autenticado']);
    exit();
}

$teamId = isset($_GET['team_id']) ? intval($_GET['team_id']) : 0;

if ($teamId <= 0) {
    echo json_encode([]);
    exit();
}

// Busca membros da equipa (ajuste conforme sua estrutura de banco de dados)
$query = "SELECT u.User_ID, u.User_Name 
          FROM utilizadores u
          JOIN equipa_projeto ep ON u.User_ID = ep.User_ID
          WHERE ep.equipa = (SELECT nome_equipa FROM equipa WHERE equipa_id = ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $teamId);
$stmt->execute();
$result = $stmt->get_result();

$members = [];
while ($row = $result->fetch_assoc()) {
    $members[] = $row;
}

echo json_encode($members);
?>