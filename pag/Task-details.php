<?php
session_start();
require "../bd/connect.php";

// Verificar se é uma requisição AJAX
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Get task ID from either GET or POST
$task_id = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $task_id = intval($_GET['id']);
} elseif (isset($_POST['task_id']) && is_numeric($_POST['task_id'])) {
    $task_id = intval($_POST['task_id']);
}

if (!$task_id) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        die(json_encode(['error' => 'ID da tarefa inválido']));
    } else {
        die("ID da tarefa inválido");
    }
}

try {
    // Consulta para obter os dados da tarefa
    $sql = "SELECT 
        t.ID_Tarefa,
        t.Tarefa_Name AS name,
        t.Descrição AS description,
        t.Data_Início AS start_date,
        t.Data_Fim AS end_date,
        t.Projeto_ID AS project_id,
        p.Projeto_Name AS project_name,
        t.User_Responsável AS responsible_id,
        u.User_Name AS responsible_name,
        u.Email AS responsible_email,
        COALESCE(e.ID_Estado, 1) AS status_id,  -- Valor padrão 1 se for NULL
        COALESCE(e.Nome_Estado, 'Em Andamento') AS status_name  -- Valor padrão
    FROM tarefa t
    LEFT JOIN projeto p ON t.Projeto_ID = p.Projeto_ID
    LEFT JOIN utilizadores u ON t.User_Responsável = u.User_ID
    LEFT JOIN estado_tarefa et ON t.ID_Tarefa = et.ID_Tarefa
    LEFT JOIN estado e ON et.ID_Estado = e.ID_Estado
    WHERE t.ID_Tarefa = ?
    ORDER BY et.Data_Estado DESC
    LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $task_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Tarefa não encontrada");
    }

    $task = $result->fetch_assoc();

    // Verificar se o usuário é o responsável pela tarefa
    $is_responsible = ($_SESSION['user']['User_ID'] ?? null) == $task['responsible_id'];

    // Buscar todos os membros da tarefa
    $members_sql = "SELECT 
                    u.User_ID,
                    u.User_Name,
                    u.Email
                  FROM equipa_tarefa et
                  JOIN utilizadores u ON et.User_ID = u.User_ID
                  WHERE et.ID_Tarefa = ?";
    $members_stmt = $conn->prepare($members_sql);
    $members_stmt->bind_param("i", $task_id);
    $members_stmt->execute();
    $members_result = $members_stmt->get_result();
    $members = $members_result->fetch_all(MYSQLI_ASSOC);

    // Buscar todos os comentários da tarefa
    $comments_sql = "SELECT 
                    ct.ID_Comentario,
                    ct.Comentario,
                    ct.Data_Comentario,
                    u.User_Name,
                    u.User_ID
                  FROM comentarios_tarefa ct
                  JOIN utilizadores u ON ct.User_ID = u.User_ID
                  WHERE ct.ID_Tarefa = ?
                  ORDER BY ct.Data_Comentario";
    $comments_stmt = $conn->prepare($comments_sql);
    $comments_stmt->bind_param("i", $task_id);
    $comments_stmt->execute();
    $comments_result = $comments_stmt->get_result();
    $comments = $comments_result->fetch_all(MYSQLI_ASSOC);

    // Buscar todos os anexos da tarefa
    $attachments_sql = "SELECT 
                        at.ID_Anexo, 
                        at.Título AS title, 
                        at.Descrição AS description, 
                        at.Link_Anexo AS file_path, 
                        at.Data_Anexo AS attachment_date,
                        u.User_Name AS user_name
                      FROM anexos_tarefa at
                      JOIN utilizadores u ON at.User_ID = u.User_ID
                      WHERE at.ID_Tarefa = ? 
                      ORDER BY at.Data_Anexo DESC";
    $attachments_stmt = $conn->prepare($attachments_sql);
    $attachments_stmt->bind_param("i", $task_id);
    $attachments_stmt->execute();
    $attachments_result = $attachments_stmt->get_result();
    $attachments = $attachments_result->fetch_all(MYSQLI_ASSOC);

    // Se for AJAX, retornar JSON
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'task' => $task,
            'members' => $members,
            'comments' => $comments,
            'attachments' => $attachments
        ]);
        exit;
    }

} catch (Exception $e) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        die(json_encode(['error' => $e->getMessage()]));
    } else {
        die($e->getMessage());
    }
}

// Processar adição de membros (não-AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id']) && isset($_POST['task_id'])) {
    try {
        $user_id = intval($_POST['user_id']);
        $task_id = intval($_POST['task_id']);

        // Verificar se o usuário já está na equipe
        $check_sql = "SELECT * FROM equipa_tarefa WHERE ID_Tarefa = ? AND User_ID = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ii", $task_id, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows === 0) {
            // Adicionar usuário à equipe
            $insert_sql = "INSERT INTO equipa_tarefa (ID_Tarefa, User_ID) VALUES (?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("ii", $task_id, $user_id);
            $insert_stmt->execute();
        }

    } catch (Exception $e) {
        error_log("Erro ao adicionar membro: " . $e->getMessage());
    }
}

// Apenas renderizar HTML se não for uma requisição AJAX
if (!$is_ajax) {
    ?>
    <!DOCTYPE html>
    <html lang="pt">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Detalhes da Tarefa</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </head>

    <body>
        <div class="container mt-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">Detalhes da Tarefa</h4>

                    </div>
                    <div>
                        <?php if ($is_responsible): ?>
                            <button type="button" class="btn btn-warning me-2" id="edit-task-btn">
                                <i class="fas fa-edit me-1"></i> Editar
                            </button>
                        <?php endif; ?>
                        <?php if ($is_responsible): ?>
                            <button type="button" class="btn btn-danger delete-task-btn" data-task-id="<?php echo $task_id; ?>">
                                <i class="fas fa-trash me-1"></i> Eliminar
                            </button>
                        <?php endif; ?>
                        <button type="button" class="btn btn-success me-2" id="update-task-btn" style="display: none;"
                            data-task-id="<?php echo $task_id; ?>" onclick="updateTask(<?php echo $task_id; ?>)">
                            <i class="fas fa-save me-1"></i> Atualizar
                        </button>
                        <button type="button" class="btn btn-secondary" id="cancel-edit-btn" style="display: none;">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Projeto:</label>
                        <a href="javascript:void(0);" id="project-link" class="text-decoration-none"
                            data-project-id="<?php echo $project_id; ?>">
                            <span id="task-project-name"></span>
                        </a>
                    </div>
                    <form id="task-details-form">
                        <div class="mb-3">


                            <label for="task-name" class="form-label">Nome da Tarefa</label>
                            <input type="text" class="form-control" id="task-name" name="task-name"
                                value="<?php echo htmlspecialchars($task['name'] ?? ''); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="task-description" class="form-label">Descrição</label>
                            <textarea class="form-control" id="task-description" name="task-description" rows="3"
                                readonly><?php echo htmlspecialchars($task['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Responsável pela Tarefa</label>
                            <div class="form-control bg-light" readonly>
                                <?php echo htmlspecialchars($task['responsible_name'] ?? 'N/A'); ?>
                                <?php if (isset($task['responsible_email'])): ?>
                                    <small
                                        class="text-muted">(<?php echo htmlspecialchars($task['responsible_email']); ?>)</small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="start-date" class="form-label">Data de Início</label>
                                <input type="date" class="form-control" id="start-date" name="start-date"
                                    value="<?php echo htmlspecialchars($task['start_date'] ?? ''); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="end-date" class="form-label">Data de Conclusão</label>
                                <input type="date" class="form-control" id="end-date" name="end-date"
                                    value="<?php echo htmlspecialchars($task['end_date'] ?? ''); ?>" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="task-status" class="form-label">Estado da Tarefa</label>
                            <select class="form-select" id="task-status" name="task-status" disabled>
                                <?php
                                $status_sql = "SELECT * FROM estado";
                                $status_result = $conn->query($status_sql);
                                while ($status = $status_result->fetch_assoc()) {
                                    $selected = (isset($task['status_id']) && $status['ID_Estado'] == $task['status_id']) ? 'selected' : '';
                                    echo '<option value="' . $status['ID_Estado'] . '" ' . $selected . '>' . $status['Nome_Estado'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </form>

                    <ul class="nav nav-tabs" id="taskTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="team-tab" data-bs-toggle="tab" data-bs-target="#equipa"
                                type="button" role="tab" aria-controls="equipa" aria-selected="true">
                                Equipa
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="attachments-tab" data-bs-toggle="tab" data-bs-target="#anexos"
                                type="button" role="tab" aria-controls="anexos" aria-selected="false">
                                Anexos
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="comments-tab" data-bs-toggle="tab" data-bs-target="#comentarios"
                                type="button" role="tab" aria-controls="comentarios" aria-selected="false">
                                Comentários
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="taskTabsContent">
                        <!-- Seção de Membros da Equipa -->
                        <div class="tab-pane fade show active" id="equipa" role="tabpanel" aria-labelledby="team-tab">
                            <?php if ($is_responsible): ?>
                                <div class="mb-4">
                                    <h5>Adicionar Membro à Equipa</h5>
                                    <form id="add-member-form" class="row g-3">
                                        <input type="hidden" name="task_id" value="<?php echo $task_id; ?>">
                                        <div class="col-md-8">
                                            <label for="user-select" class="form-label">Selecionar Utilizador</label>
                                            <select class="form-select" id="user-select" name="user_id" required>
                                                <option value="">Selecione um utilizador...</option>
                                                <?php
                                                $available_users_sql = "SELECT u.User_ID, u.User_Name, u.Email 
                                                                  FROM utilizadores u
                                                                  WHERE u.User_ID NOT IN (
                                                                      SELECT et.User_ID 
                                                                      FROM equipa_tarefa et 
                                                                      WHERE et.ID_Tarefa = ?
                                                                  )
                                                                  AND u.User_ID != ?  
                                                                  AND u.Tipo_User = 1";
                                                $available_users_stmt = $conn->prepare($available_users_sql);
                                                $available_users_stmt->bind_param("ii", $task_id, $task['responsible_id']);
                                                $available_users_stmt->execute();
                                                $available_users_result = $available_users_stmt->get_result();

                                                while ($user = $available_users_result->fetch_assoc()) {
                                                    echo '<option value="' . $user['User_ID'] . '">'
                                                        . htmlspecialchars($user['User_Name']) . ' ('
                                                        . htmlspecialchars($user['Email']) . ')</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i> Adicionar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            <?php endif; ?>

                            <?php if (count($members) > 0) { ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nome</th>
                                                <th>Email</th>
                                                <?php if ($is_responsible): ?>
                                                    <th>Ações</th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($members as $member) { ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($member['User_Name']); ?></td>
                                                    <td><?php echo htmlspecialchars($member['Email']); ?></td>
                                                    <?php if ($is_responsible): ?>
                                                        <td>
                                                            <button class="btn btn-sm btn-danger remove-member-btn"
                                                                data-user-id="<?php echo $member['User_ID']; ?>"
                                                                data-task-id="<?php echo $task_id; ?>">
                                                                <i class="fas fa-trash"></i> Remover
                                                            </button>
                                                        </td>
                                                    <?php endif; ?>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } else { ?>
                                <div class="alert alert-info">Esta tarefa não tem membros associados.</div>
                            <?php } ?>
                        </div>

                        <!-- Seção de Anexos -->
                        <div id="anexos" class="tab-pane fade">
                            <?php if (count($attachments) > 0) { ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Título</th>
                                                <th>Descrição</th>
                                                <th>Data</th>
                                                <th>Inserido por</th>
                                                <th>Download</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($attachments as $attachment) {
                                                $file_name = basename($attachment['file_path']);
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($attachment['title']); ?></td>
                                                    <td><?php echo htmlspecialchars($attachment['description']); ?></td>
                                                    <td><?php echo htmlspecialchars($attachment['attachment_date']); ?></td>
                                                    <td><?php echo htmlspecialchars($attachment['user_name']); ?></td>
                                                    <td>
                                                        <a href="<?php echo htmlspecialchars($attachment['file_path']); ?>"
                                                            class="btn btn-sm btn-primary" target="_blank"
                                                            download="<?php echo htmlspecialchars($file_name); ?>">
                                                            <i class="fas fa-download"></i> Download
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } else { ?>
                                <div class="alert alert-info">Esta tarefa não possui anexos.</div>
                            <?php } ?>

                            <div class="mt-4">
                                <h5>Adicionar Novo Anexo</h5>
                                <form id="upload-attachment-form" enctype="multipart/form-data">
                                    <input type="hidden" name="task_id" value="<?php echo $task_id; ?>">
                                    <input type="hidden" name="project_id" value="<?php echo $task['project_id']; ?>">
                                    <div class="mb-3">
                                        <label for="attachment-title" class="form-label">Título</label>
                                        <input type="text" class="form-control" id="attachment-title"
                                            name="attachment_title" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="attachment-description" class="form-label">Descrição</label>
                                        <textarea class="form-control" id="attachment-description"
                                            name="attachment_description" rows="2"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="attachment-file" class="form-label">Arquivo</label>
                                        <input type="file" class="form-control" id="attachment-file" name="attachment_file"
                                            required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-upload"></i> Enviar Anexo
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Seção de Comentários -->
                        <div id="comentarios" class="tab-pane fade">
                            <div id="comments-container" style="max-height: 400px; overflow-y: auto; margin-bottom: 20px;"
                                class="border rounded p-3">
                                <?php
                                if (count($comments) > 0) {
                                    foreach ($comments as $comment) {
                                        $is_current_user = ($comment['User_ID'] == $_SESSION['user']['User_ID'] ?? null);
                                        ?>
                                        <div class="mb-1 <?php echo $is_current_user ? 'text-end' : ''; ?>">
                                            <div
                                                class="d-flex <?php echo $is_current_user ? 'justify-content-end' : 'justify-content-start'; ?>">
                                                <div class="<?php echo $is_current_user ? 'bg-light text-black' : 'bg-light'; ?> p-2 rounded"
                                                    style="max-width: 90%;">
                                                    <small
                                                        class="d-block fw-bold"><?php echo htmlspecialchars($comment['User_Name']); ?></small>
                                                    <small
                                                        class="d-block fw-normal"><?php echo htmlspecialchars($comment['Comentario']); ?></small>
                                                    <small
                                                        class="d-block fw-lighter fst-italic"><?php echo date('d/m/Y H:i', strtotime($comment['Data_Comentario'])); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                } else {
                                    echo '<div class="alert alert-info">Nenhum comentário encontrado para esta tarefa.</div>';
                                }
                                ?>
                            </div>

                            <form id="add-comment-form" method="POST">
                                <input type="hidden" name="task_id" value="<?php echo $task_id; ?>">
                                <div class="mb-3">
                                    <label for="comment-text" class="form-label">Adicionar Comentário</label>
                                    <textarea class="form-control" id="comment-text" name="comment_text" rows="3"
                                        required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i> Enviar Comentário
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
    <?php
}
?>