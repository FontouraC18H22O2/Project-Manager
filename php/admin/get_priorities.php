<?php
require_once '../../bd/connect.php';

$sql = "SELECT * FROM prioridade";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['ID_Prioridade']}</td>
            <td>{$row['Nome_Prioridade']}</td>
            <td><span style='background-color:{$row['Cor_Prioridade']}; padding: 5px; border-radius: 3px;'>{$row['Cor_Prioridade']}</span></td>
            <td>
                <button class='btn btn-sm btn-primary edit-btn' data-type='priority' data-id='{$row['ID_Prioridade']}'>
                    <i class='fas fa-edit'></i> Editar
                </button>
                <button class='btn btn-sm btn-danger delete-single-btn' data-type='priority' data-id='{$row['ID_Prioridade']}'>
                    <i class='fas fa-trash'></i> Eliminar
                </button>
            </td>
          </tr>";
}
?>