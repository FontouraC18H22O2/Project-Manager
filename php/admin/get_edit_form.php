<?php
require_once '../../bd/connect.php';

$type = $_GET['type'];
$id = $_GET['id'];

if ($type === 'user') {
    $sql = "SELECT * FROM utilizadores WHERE User_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo "<form id='edit-form' data-type='user'>
            <input type='hidden' name='id' value='{$row['User_ID']}'>
            <input type='hidden' name='type' value='user'>
            
            <div class='mb-3'>
                <label class='form-label'>Nome</label>
                <input type='text' name='name' class='form-control' value='{$row['User_Name']}' required>
            </div>
            
            <div class='mb-3'>
                <label class='form-label'>Email</label>
                <input type='email' name='email' class='form-control' value='{$row['Email']}' required>
            </div>
            
            <div class='mb-3'>
                <label class='form-label'>Tipo de Utilizador</label>
                <select name='user_type' class='form-select' required>
                    <option value='1' " . ($row['Tipo_User'] == 1 ? 'selected' : '') . ">Ativo</option>
                    <option value='2' " . ($row['Tipo_User'] == 2 ? 'selected' : '') . ">Desativado</option>
                    <option value='3' " . ($row['Tipo_User'] == 3 ? 'selected' : '') . ">Novo</option>
                    <option value='4' " . ($row['Tipo_User'] == 4 ? 'selected' : '') . ">Admin</option>
                </select>
            </div>
            
            <button type='submit' class='btn btn-primary'>Guardar</button>
          </form>";
} elseif ($type === 'priority') {
    $sql = "SELECT * FROM prioridade WHERE ID_Prioridade = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo "<form id='edit-form' data-type='priority'>
            <input type='hidden' name='id' value='{$row['ID_Prioridade']}'>
            <input type='hidden' name='type' value='priority'>
            
            <div class='mb-3'>
                <label class='form-label'>Nome da Prioridade</label>
                <input type='text' name='name' class='form-control' value='{$row['Nome_Prioridade']}' required>
            </div>
            
            <div class='mb-3'>
                <label class='form-label'>Cor</label>
                <input type='color' name='color' class='form-control form-control-color' value='{$row['Cor_Prioridade']}' required>
            </div>
            
            <button type='submit' class='btn btn-primary'>Guardar</button>
          </form>";
} elseif ($type === 'state') {
    $sql = "SELECT * FROM estado WHERE ID_Estado = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo "<form id='edit-form' data-type='state'>
            <input type='hidden' name='id' value='{$row['ID_Estado']}'>
            <input type='hidden' name='type' value='state'>
            
            <div class='mb-3'>
                <label class='form-label'>Nome do Estado</label>
                <input type='text' name='name' class='form-control' value='{$row['Nome_Estado']}' required>
            </div>
            
            <button type='submit' class='btn btn-primary'>Guardar</button>
          </form>";
} elseif ($type === 'usertype') {
    $sql = "SELECT * FROM tipouser WHERE Tipo_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo "<form id='edit-form' data-type='usertype'>
            <input type='hidden' name='id' value='{$row['Tipo_ID']}'>
            <input type='hidden' name='type' value='usertype'>
            
            <div class='mb-3'>
                <label class='form-label'>Nome do Tipo</label>
                <input type='text' name='name' class='form-control' value='{$row['Tipo_User']}' required>
            </div>
            
            <button type='submit' class='btn btn-primary'>Guardar</button>
          </form>";
}   
?>