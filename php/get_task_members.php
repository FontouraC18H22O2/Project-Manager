<?php
require_once "../bd/connect.php";
session_start();

header('Content-Type: text/html'); // Retornamos HTML

if (!isset($_GET['task_id'])) {
    die('<div class="alert alert-danger">ID da tarefa não fornecido</div>');
}

$task_id = intval($_GET['task_id']);

try {
    // Buscar membros da tarefa
    $members_sql = "SELECT 
                    u.User_ID,
                    u.User_Name,
                    u.Email
                  FROM equipa_tarefa et
                  JOIN utilizadores u ON et.User_ID = u.User_ID
                  WHERE et.ID_Tarefa = ?";
    $stmt = $conn->prepare($members_sql);
    $stmt->bind_param("i", $task_id);
    $stmt->execute();
    $members = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Verificar se o usuário atual é responsável
    $is_responsible = false;
    $task_sql = "SELECT User_Responsável FROM tarefa WHERE ID_Tarefa = ?";
    $task_stmt = $conn->prepare($task_sql);
    $task_stmt->bind_param("i", $task_id);
    $task_stmt->execute();
    $task_result = $task_stmt->get_result();
    
    if ($task_result->num_rows > 0) {
        $task = $task_result->fetch_assoc();
        $is_responsible = ($_SESSION['user']['User_ID'] ?? null) == $task['User_Responsável'];
    }

    if (!empty($members)) {
        echo '<div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>';
        
        if ($is_responsible) {
            echo '<th>Ações</th>';
        }
        
        echo '</tr>
                    </thead>
                    <tbody>';
        
        foreach ($members as $member) {
            echo '<tr>
                    <td>'.htmlspecialchars($member['User_Name']).'</td>
                    <td>'.htmlspecialchars($member['Email']).'</td>';
            
            if ($is_responsible) {
                echo '<td>
                        <button class="btn btn-sm btn-danger remove-member-btn"
                            data-user-id="'.$member['User_ID'].'"
                            data-task-id="'.$task_id.'">
                            <i class="fas fa-trash"></i> Remover
                        </button>
                      </td>';
            }
            
            echo '</tr>';
        }
        
        echo '</tbody>
            </table>
        </div>';
    } else {
        echo '<div class="alert alert-info">Esta tarefa não tem membros associados.</div>';
    }

} catch (Exception $e) {
    echo '<div class="alert alert-danger">Erro ao carregar membros: '.htmlspecialchars($e->getMessage()).'</div>';
}