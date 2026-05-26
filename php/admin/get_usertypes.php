<?php
require_once '../../bd/connect.php';

$sql = "SELECT * FROM tipouser";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['Tipo_ID']}</td>
            <td>{$row['Tipo_User']}</td>
            <td>
                <button class='btn btn-sm btn-primary edit-btn' data-type='usertype' data-id='{$row['Tipo_ID']}'>
                    <i class='fas fa-edit'></i> Editar
                </button>
                <button class='btn btn-sm btn-danger delete-single-btn' data-type='usertype' data-id='{$row['Tipo_ID']}'>
                    <i class='fas fa-trash'></i> Eliminar
                </button>
            </td>
          </tr>";
}
?>