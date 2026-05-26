<?php
require_once '../../bd/connect.php';

// Consulta corrigida usando o nome correto da coluna (Tipo_User em vez de Descricao)
$sql = "SELECT u.User_ID, u.User_Name, u.Email, t.Tipo_User 
        FROM utilizadores u
        LEFT JOIN tipouser t ON u.Tipo_User = t.Tipo_ID";

$result = $conn->query($sql);

// Verificar se a consulta foi bem-sucedida
if ($result === false) {
    die("Erro na consulta SQL: " . $conn->error);
}

// Verificar se há resultados
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Usamos diretamente o Tipo_User vindo do banco de dados
        $type = $row['Tipo_User'] ?? 'Desconhecido';
        
        echo "<tr>
                <td>{$row['User_ID']}</td>
                <td>{$row['User_Name']}</td>
                <td>{$row['Email']}</td>
                <td>{$type}</td>
                <td>
                    <button class='btn btn-sm btn-primary edit-btn' data-type='user' data-id='{$row['User_ID']}'>Editar</button>
                </td>
                
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>Nenhum usuário encontrado</td></tr>";
}
?>