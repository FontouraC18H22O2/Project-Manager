<?php
require_once '../../bd/connect.php';
header('Content-Type: application/json');

$response = ['success' => false];

// Verificar se os dados foram recebidos corretamente
if (!isset($_POST['type']) || !isset($_POST['ids'])) {
    $response['error'] = 'Dados incompletos';
    echo json_encode($response);
    exit();
}

$type = $_POST['type'];
$ids = json_decode($_POST['ids']);

// Debug - verificar dados recebidos
error_log("Type received: " . $type);
error_log("IDs received: " . print_r($ids, true));

// Verificar se há IDs para eliminar
if (empty($ids)) {
    $response['error'] = 'Nenhum item selecionado';
    echo json_encode($response);
    exit();
}

try {
    // Mapear tipos para tabelas e campos ID
    $table = match($type) {
        'usertype' => 'tipouser',
        'priority' => 'prioridade',
        'state' => 'estado',
        default => throw new Exception("Tipo inválido")
    };
    
    $idField = match($type) {
        'usertype' => 'Tipo_ID',
        'priority' => 'ID_Prioridade',
        'state' => 'ID_Estado',
        default => throw new Exception("Tipo inválido")
    };
    
    // Verificar se há referências antes de eliminar
    if ($type === 'usertype') {
        $checkSql = "SELECT COUNT(*) as count FROM utilizadores WHERE Tipo_User IN (".implode(',', array_map('intval', $ids)).")";
        $result = $conn->query($checkSql);
        if ($result && $result->fetch_assoc()['count'] > 0) {
            throw new Exception("Não pode eliminar tipos em uso por utilizadores");
        }
    }
    
    // Sanitizar os IDs
    $sanitizedIds = array_map('intval', $ids);
    $placeholders = implode(',', $sanitizedIds);
    
    $sql = "DELETE FROM $table WHERE $idField IN ($placeholders)";
    error_log("SQL query: " . $sql); // Debug
    
    if ($conn->query($sql)) {
        $response = [
            'success' => true, 
            'affected_rows' => $conn->affected_rows,
            'message' => 'Itens eliminados com sucesso'
        ];
    } else {
        $response['error'] = $conn->error;
    }
} catch (Exception $e) {
    $response['error'] = $e->getMessage();
}

echo json_encode($response);
?>