<?php
session_start();
require "../bd/connect.php";
require "../php/mail_config.php"; // Inclui o arquivo de configuração de email

// Verificar se é uma requisição AJAX
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Verificar se o ID do projeto foi passado
if (!isset($_GET['project_id']) || !is_numeric($_GET['project_id'])) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        die(json_encode(['error' => 'ID do projeto inválido']));
    } else {
        die("ID do projeto inválido");
    }
}

$project_id = intval($_GET['project_id']);

try {
    // Consulta para obter os dados do projeto
    $sql = "SELECT 
            p.Projeto_ID,
            p.Projeto_Name AS name,
            p.Descrição AS description,
            p.Data_Início AS start_date,
            p.Data_Fim AS end_date,
            p.User_Responsável AS manager_id,
            u.User_Name AS manager_name,
            u.Email AS manager_email,
            pr.ID_Prioridade AS priority_id,
            pr.Nome_Prioridade AS priority_name,
            pr.Cor_Prioridade AS priority_color
        FROM projeto p 
        LEFT JOIN utilizadores u ON p.User_Responsável = u.User_ID
        LEFT JOIN prioridade_projeto pp ON p.Projeto_ID = pp.Projeto_ID
        LEFT JOIN prioridade pr ON pp.ID_Prioridade = pr.ID_Prioridade
        WHERE p.Projeto_ID = ?
        GROUP BY p.Projeto_ID";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Projeto não encontrado");
    }

    $project = $result->fetch_assoc();

    // Verificar se o usuário é o gerente
    $is_manager = ($_SESSION['user']['User_ID'] ?? null) == $project['manager_id'];

    // Buscar todas as tarefas do projeto
$tasks_sql = "SELECT 
            t.ID_Tarefa,
            t.Tarefa_Name,
            t.Descrição,
            t.Data_Início,
            t.Data_Fim,
            e.Nome_Estado as status
          FROM tarefa t
          LEFT JOIN estado_tarefa et ON t.ID_Tarefa = et.ID_Tarefa
          LEFT JOIN estado e ON et.ID_Estado = e.ID_Estado
          WHERE t.Projeto_ID = ?
          AND (e.Nome_Estado != 'Eliminado' OR e.Nome_Estado IS NULL)";
    $tasks_stmt = $conn->prepare($tasks_sql);
    $tasks_stmt->bind_param("i", $project_id);
    $tasks_stmt->execute();
    $tasks_result = $tasks_stmt->get_result();
    $tasks = $tasks_result->fetch_all(MYSQLI_ASSOC);

    // Buscar todos os utilizadores envolvidos no projeto
    $members_sql = "SELECT 
                    u.User_ID,
                    u.User_Name,
                    u.Email
                  FROM equipa_projeto ep
                  JOIN utilizadores u ON ep.User_ID = u.User_ID
                  WHERE ep.Projeto_ID = ?";
    $members_stmt = $conn->prepare($members_sql);
    $members_stmt->bind_param("i", $project_id);
    $members_stmt->execute();
    $members_result = $members_stmt->get_result();
    $members = $members_result->fetch_all(MYSQLI_ASSOC);

    // Se for AJAX, retornar JSON
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'project' => $project,
            'tasks' => $tasks,
            'members' => $members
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
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id']) && isset($_POST['project_id'])) {
    try {
        $user_id = intval($_POST['user_id']);
        $project_id = intval($_POST['project_id']);

        // Verificar se o usuário já está na equipe
        $check_sql = "SELECT * FROM equipa_projeto WHERE Projeto_ID = ? AND User_ID = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ii", $project_id, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows === 0) {
            // Adicionar usuário à equipe
            $insert_sql = "INSERT INTO equipa_projeto (Projeto_ID, User_ID) VALUES (?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("ii", $project_id, $user_id);
            $insert_stmt->execute();

            // Obter informações para o email
            $user_query = "SELECT User_Name, Email FROM utilizadores WHERE User_ID = ?";
            $user_stmt = $conn->prepare($user_query);
            $user_stmt->bind_param("i", $user_id);
            $user_stmt->execute();
            $user_result = $user_stmt->get_result();
            $user_data = $user_result->fetch_assoc();

            $project_query = "SELECT Projeto_Name FROM projeto WHERE Projeto_ID = ?";
            $project_stmt = $conn->prepare($project_query);
            $project_stmt->bind_param("i", $project_id);
            $project_stmt->execute();
            $project_result = $project_stmt->get_result();
            $project_data = $project_result->fetch_assoc();

            $manager_name = $_SESSION['user']['User_Name'] ?? 'Gestor do Projeto';

            // Enviar email de notificação
            $email_sent = sendTeamNotificationEmail(
                $user_data['Email'],
                $user_data['User_Name'],
                $project_data['Projeto_Name'],
                $manager_name
            );

            if (!$email_sent) {
                error_log("Falha ao enviar email de notificação para " . $user_data['Email']);
            }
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
        <title>Detalhes do Projeto</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </head>

    <body>
        <div class="container mt-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detalhes do Projeto</h4>
                    <div>
                        <?php if ($is_manager): ?>
                            <button type="button" class="btn btn-warning me-2" id="edit-project-btn">
                                <i class="fas fa-edit me-1"></i> Editar
                            </button>
                        <?php endif; ?>
                        <?php if ($is_manager): ?>
                           <button type="button" class="btn btn-danger delete-project-btn" data-project-id="<?php echo $project_id; ?>">
                         <i class="fas fa-trash me-1"></i> Eliminar
                        </button>
                        <?php endif; ?>
                        <button type="button" class="btn btn-success me-2" id="update-project-btn" style="display: none;"
                            onclick="updateProject(<?php echo $project_id; ?>)">
                            <i class="fas fa-save me-1"></i> Atualizar
                        </button>
                        <button type="button" class="btn btn-secondary" id="cancel-edit-btn" style="display: none;">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form id="project-details-form">
                        <div class="mb-3">
                            <label for="project-name" class="form-label">Nome do Projeto</label>
                            <input type="text" class="form-control" id="project-name" name="project-name"
                                value="<?php echo htmlspecialchars($project['name'] ?? ''); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="project-description" class="form-label">Descrição</label>
                            <textarea class="form-control" id="project-description" name="project-description" rows="3"
                                readonly><?php echo htmlspecialchars($project['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Responsável pelo Projeto</label>
                            <div class="form-control bg-light" readonly>
                                <?php echo htmlspecialchars($project['manager_name'] ?? 'N/A'); ?>
                                <?php if (isset($project['manager_email'])): ?>
                                    <small
                                        class="text-muted">(<?php echo htmlspecialchars($project['manager_email']); ?>)</small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="start-date" class="form-label">Data de Início</label>
                                <input type="date" class="form-control" id="start-date" name="start-date"
                                    value="<?php echo htmlspecialchars($project['start_date'] ?? ''); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="end-date" class="form-label">Data de Conclusão</label>
                                <input type="date" class="form-control" id="end-date" name="end-date"
                                    value="<?php echo htmlspecialchars($project['end_date'] ?? ''); ?>" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="priority" class="form-label">Prioridade</label>
                            <select class="form-control" id="priority" name="priority" disabled>
                                <?php
                                $priorities_sql = "SELECT * FROM prioridade";
                                $priorities_result = $conn->query($priorities_sql);
                                while ($priority = $priorities_result->fetch_assoc()) {
                                    $selected = ($priority['ID_Prioridade'] == $project['priority_id']) ? 'selected' : '';
                                    echo '<option value="' . $priority['ID_Prioridade'] . '" ' . $selected . '>' . $priority['Nome_Prioridade'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="project-status" class="form-label">Estado do Projeto</label>
                            <select class="form-control" id="project-status" name="project-status" disabled>
                                <?php
                                $status_sql = "SELECT e.ID_Estado, e.Nome_Estado 
                                          FROM estado_projeto ep
                                          JOIN estado e ON ep.ID_Estado = e.ID_Estado
                                          WHERE ep.Projeto_ID = ?
                                          ORDER BY ep.Data_Estado DESC
                                          LIMIT 1";
                                $status_stmt = $conn->prepare($status_sql);
                                $status_stmt->bind_param("i", $project_id);
                                $status_stmt->execute();
                                $status_result = $status_stmt->get_result();
                                $current_status = $status_result->fetch_assoc();

                                $all_status_sql = "SELECT * FROM estado";
                                $all_status_result = $conn->query($all_status_sql);

                                while ($status = $all_status_result->fetch_assoc()) {
                                    $selected = ($current_status && $status['ID_Estado'] == $current_status['ID_Estado']) ? 'selected' : '';
                                    echo '<option value="' . $status['ID_Estado'] . '" ' . $selected . '>' . $status['Nome_Estado'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </form>

                    <ul class="nav nav-tabs" id="projectTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tasks-tab" data-bs-toggle="tab" data-bs-target="#tarefas"
                                type="button" role="tab" aria-controls="tarefas" aria-selected="true">
                                Tarefas
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="team-tab" data-bs-toggle="tab" data-bs-target="#equipa"
                                type="button" role="tab" aria-controls="equipa" aria-selected="false">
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

                    <div class="tab-content" id="projectTabsContent">
                        <!-- Seção de Tarefas -->
                        <div class="tab-pane fade show active" id="tarefas" role="tabpanel" aria-labelledby="tasks-tab">
                            <button type="button" class="btn btn-primary mb-3" id="show-create-task-form">
                                <i class="fas fa-plus me-1"></i> Criar Tarefa
                            </button>

                            <div class="card mb-4" id="create-task-form-container" style="display: none;">
                                <div class="card-body">
                                    <form id="create-task-form">
                                        <input type="hidden" id="project-id" value="<?= $project_id ?>">

                                        <div class="mb-4">
                                            <h5 class="mb-3"><i class="fas fa-info-circle"></i> Informações Básicas</h5>
                                            <div class="form-group mb-3">
                                                <label for="task-name" class="form-label">Nome da Tarefa*</label>
                                                <input type="text" class="form-control" id="task-name" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="description" class="form-label">Descrição*</label>
                                                <textarea class="form-control" id="description" rows="3"
                                                    required></textarea>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <h5 class="mb-3"><i class="fas fa-users"></i> Atribuição</h5>
                                            <div class="form-group">
                                                <label for="task-responsible" class="form-label">Responsável pela
                                                    Tarefa*</label>
                                                <select class="form-select" id="task-responsible" required>
                                                    <?php
                                                    $usersQuery = "SELECT u.User_ID, u.User_Name 
                                                              FROM utilizadores u
                                                              JOIN equipa_projeto ep ON u.User_ID = ep.User_ID
                                                              WHERE ep.Projeto_ID = ?
                                                              AND u.Tipo_User = 1";
                                                    $usersStmt = $conn->prepare($usersQuery);
                                                    $usersStmt->bind_param("i", $project_id);
                                                    $usersStmt->execute();
                                                    $usersResult = $usersStmt->get_result();

                                                    while ($user = $usersResult->fetch_assoc()): ?>
                                                        <option value="<?= $user['User_ID'] ?>"
                                                            <?= $user['User_ID'] == $_SESSION['user']['User_ID'] ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($user['User_Name']) ?>
                                                        </option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <h5 class="mb-3"><i class="far fa-calendar-alt"></i> Período da Tarefa</h5>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="start-date" class="form-label">Data de Início*</label>
                                                        <input type="date" class="form-control" id="start-date" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="end-date" class="form-label">Data de Conclusão*</label>
                                                        <input type="date" class="form-control" id="end-date" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <h5 class="mb-3"><i class="fas fa-info-circle"></i> Estado da Tarefa</h5>
                                            <div class="form-group">
                                                <label for="task-status" class="form-label">Estado*</label>
                                                <select class="form-select" id="task-status" required>
                                                    <?php
                                                    $statusQuery = "SELECT ID_Estado, Nome_Estado FROM estado";
                                                    $statusResult = $conn->query($statusQuery);
                                                    while ($status = $statusResult->fetch_assoc()) {
                                                        $selected = $status['ID_Estado'] == 1 ? 'selected' : '';
                                                        echo '<option value="' . $status['ID_Estado'] . '" ' . $selected . '>' . $status['Nome_Estado'] . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-secondary" id="cancel-task-btn">
                                                <i class="fas fa-times me-1"></i> Cancelar
                                            </button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-plus-circle me-1"></i> Criar Tarefa
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <?php if (count($tasks) > 0) { ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nome</th>
                                                <th>Descrição</th>
                                                <th>Data Início</th>
                                                <th>Data Conclusão</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($tasks as $task) { ?>
                                                <tr>
                                                    <td onclick="loadTaskDetails(<?php echo $task['ID_Tarefa']; ?>)">
                                                        <?php echo htmlspecialchars($task['Tarefa_Name']); ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($task['Descrição']); ?></td>
                                                    <td><?php echo htmlspecialchars($task['Data_Início']); ?></td>
                                                    <td><?php echo htmlspecialchars($task['Data_Fim']); ?></td>
                                                    <td><?php echo htmlspecialchars($task['status'] ?? 'N/A'); ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } else { ?>
                                <div class="alert alert-info">Este projeto não tem tarefas associadas.</div>
                            <?php } ?>
                        </div>

                        <!-- Seção de Membros da Equipa -->
                        <div class="tab-pane fade" id="equipa" role="tabpanel" aria-labelledby="team-tab">
                            <?php if ($is_manager): ?>
                                <div class="mb-4">
                                    <h5>Adicionar Membro à Equipa</h5>
                                    <form id="add-member-form" class="row g-3">
                                        <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
                                        <div class="col-md-8">
                                            <label for="user-select" class="form-label">Selecionar Utilizador</label>
                                            <select class="form-select" id="user-select" name="user_id" required>
                                                <option value="">Selecione um utilizador...</option>
                                                <?php
                                                $available_users_sql = "SELECT u.User_ID, u.User_Name, u.Email 
                                                                  FROM utilizadores u
                                                                  WHERE u.User_ID NOT IN (
                                                                      SELECT ep.User_ID 
                                                                      FROM equipa_projeto ep 
                                                                      WHERE ep.Projeto_ID = ?
                                                                  )
                                                                  AND u.User_ID != ?  
                                                                  AND u.Tipo_User = 1";
                                                $available_users_stmt = $conn->prepare($available_users_sql);
                                                $available_users_stmt->bind_param("ii", $project_id, $project['manager_id']);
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
                                                <?php if ($is_manager): ?>
                                                    <th>Ações</th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($members as $member) { ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($member['User_Name']); ?></td>
                                                    <td><?php echo htmlspecialchars($member['Email']); ?></td>
                                                    <?php if ($is_manager): ?>
                                                        <td>
                                                            <button class="btn btn-sm btn-danger remove-member-btn"
                                                                data-user-id="<?php echo $member['User_ID']; ?>"
                                                                data-project-id="<?php echo $project_id; ?>">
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
                                <div class="alert alert-info">Este projeto não tem membros associados.</div>
                            <?php } ?>
                        </div>

                        <!-- Seção de Anexos -->
                        <div id="anexos" class="tab-pane fade">
                            <?php
                            $attachments_sql = "SELECT 
                                            a.ID_Anexo, 
                                            a.Título AS title, 
                                            a.Descrição AS description, 
                                            a.Link_Anexo AS file_path, 
                                            a.Data_Anexo AS attachment_date,
                                            u.User_Name AS user_name
                                          FROM anexos_projeto a
                                          JOIN utilizadores u ON a.User_ID = u.User_ID
                                          WHERE a.Projeto_ID = ? 
                                          ORDER BY a.Data_Anexo DESC";
                            $attachments_stmt = $conn->prepare($attachments_sql);
                            $attachments_stmt->bind_param("i", $project_id);
                            $attachments_stmt->execute();
                            $attachments_result = $attachments_stmt->get_result();
                            $attachments = $attachments_result->fetch_all(MYSQLI_ASSOC);

                            if (count($attachments) > 0) { ?>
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
                                <div class="alert alert-info">Este projeto não possui anexos.</div>
                            <?php } ?>

                            <div class="mt-4">
                                <h5>Adicionar Novo Anexo</h5>
                                <form id="upload-attachment-form" enctype="multipart/form-data">
                                    <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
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
                                $comments_sql = "SELECT 
                                            cp.ID_Comentario,
                                            cp.Comentario,
                                            cp.Data_Comentario,
                                            u.User_Name,
                                            u.User_ID
                                          FROM comentarios_projeto cp
                                          JOIN utilizadores u ON cp.User_ID = u.User_ID
                                          WHERE cp.Projeto_ID = ?
                                          ORDER BY cp.Data_Comentario";
                                $comments_stmt = $conn->prepare($comments_sql);
                                $comments_stmt->bind_param("i", $project_id);
                                $comments_stmt->execute();
                                $comments_result = $comments_stmt->get_result();
                                $comments = $comments_result->fetch_all(MYSQLI_ASSOC);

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
                                    echo '<div class="alert alert-info">Nenhum comentário encontrado para este projeto.</div>';
                                }
                                ?>
                            </div>

                            <form id="add-comment-form" method="POST">
                                <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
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

        <?php
}
?>