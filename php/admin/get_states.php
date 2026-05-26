<?php
require_once '../../bd/connect.php';

$sql = "SELECT * FROM estado";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['ID_Estado']}</td>
            <td>{$row['Nome_Estado']}</td>
            <td>
                <button class='btn btn-sm btn-primary edit-btn' data-type='state' data-id='{$row['ID_Estado']}'>
                    <i class='fas fa-edit'></i> Editar
                </button>
                <button class='btn btn-sm btn-danger delete-single-btn' data-type='state' data-id='{$row['ID_Estado']}'>
                    <i class='fas fa-trash'></i> Eliminar
                </button>
            </td>
          </tr>";
}
?>