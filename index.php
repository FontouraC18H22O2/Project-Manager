<?php
session_start();

require "./bd/connect.php";

?>

<!DOCTYPE html>
<html lang="pt">

<?php
if (!isset($_SESSION['user']))
    require "./pag/login.php";
else {
    ?>


    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Project Manager</title>
        <link rel="icon" href="img/logoicon.ico" type="image/x-icon">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.10.2/mdb.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <style>
            body {
                font-family: 'Arial', sans-serif;
                background-color: #f0f2f5;
                display: flex;
                flex-direction: column;
                height: 100%;
                margin: 0;
            }

            .sidebar {
                width: 280px;
                background: linear-gradient(135deg, #343a40, #212529);
                color: white;
                padding: 20px;
                position: fixed;
                height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                overflow-y: auto;
            }

            .sidebar h2 {
                font-weight: 700;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .sidebar h4 {
                color: white;
                font-size: medium;
            }

            .sidebar h5 {
                color: white;
            }

            .sidebar h5:last-of-type {
                margin-top: 20px;
            }

            .task-list {
                max-height: 300px;
                overflow-y: auto;
                padding-left: 10px;
                margin-top: 10px;
            }

            .task-list ul {
                padding-left: 15px;
            }

            .task-link {
                display: block;
                padding: 5px;
                border-radius: 4px;
                transition: background-color 0.2s;
            }

            .task-link:hover {
                background-color: rgba(0, 123, 255, 0.2);
            }

            .sidebar a {
                display: block;
                padding: 10px;
                color: #f8f9fa;
                font-weight: 500;
                transition: 0.3s;
            }


            .sidebar a:hover {
                background: rgb(0, 55, 255);
                border-radius: 5px;
            }

            .topbar {
                position: fixed;
                top: 0;
                left: 280px;
                right: 0;
                background: #ffffff;
                padding: 15px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                display: flex;
                justify-content: flex-end;
                align-items: center;
                z-index: 1000;
            }

            .content {
                margin-left: 300px;
                padding: 40px;
                flex-grow: 1;
            }

            .btn-primary {
                background-color: #007bff;
                border: none;
            }

            .btn-primary:hover {
                background-color: #0056b3;
            }

            .footer {
                text-align: center;
                background: rgba(0, 0, 0, 0.05);
                padding: 0px;
                margin-left: 280px;
                position: fixed;
                bottom: 0;
                width: calc(100% - 280px);
            }

            #projects-list {
                max-height: calc(100vh - 300px);
                overflow-y: auto;
            }

            .task-list {
                border-left: 2px solid rgba(255, 255, 255, 0.1);
                margin-left: 10px;
                padding-left: 10px;
            }

            .toggle-tasks {
                background: transparent;
                border: none;
                color: white;
                cursor: pointer;
                padding: 0 5px;
                font-size: 1rem;
            }

            .toggle-tasks:hover {
                color: #007bff;
            }

            .project-link,
            .task-link {
                transition: all 0.2s;
            }

            .project-link:hover,
            .task-link:hover {
                color: #007bff !important;
            }

            /* Adicione isso na seção de estilos do index.php */
            .settings-container {
                width: 100%;
                padding: 20px;
            }

            .settings-card {
                background: #ffffff;
                border-radius: 12px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                padding: 2rem;
                width: 100%;
                max-width: 1200px;
                margin: 0 auto;
            }

            .password-requirements {
                font-size: 0.875rem;
                color: #666;
            }

            .password-requirements ul {
                padding-left: 20px;
                margin-bottom: 0;
            }

            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.875rem;
            }

            .btn-outline-danger {
                color: #dc3545;
                border-color: #dc3545;
            }

            .btn-outline-danger:hover {
                color: #fff;
                background-color: #dc3545;
            }

            .btn-outline-warning {
                color: #ffc107;
                border-color: #ffc107;
            }

            .btn-outline-warning:hover {
                color: #000;
                background-color: #ffc107;
            }

            #project-link {
                color: #0d6efd;
                transition: color 0.2s;
            }

            #project-link:hover {
                color: #0a58ca;
                text-decoration: underline;
            }

            .status-em-andamento {
                color: #ffc107;
                font-weight: bold;
            }

            .status-concluido {
                color: #28a745;
                font-weight: bold;
            }

            .status-cancelado {
                color: #dc3545;
                font-weight: bold;
            }

            .status-novo {
                color: #17a2b8;
                font-weight: bold;
            }

            /* Garante que os dropdowns apareçam acima de outros elementos */
            .form-select:focus {
                z-index: 1051 !important;
                /* Acima do rodapé */
            }

            .dropdown-menu {
                z-index: 1051 !important;
                /* Acima do rodapé */
            }

            /* Estilo para o rodapé */
            footer {
                position: relative;
                z-index: 1050;
                /* Valor menor que os dropdowns */
            }

            /* Ajuste adicional para o container do formulário */
            .project-card {
                position: relative;
                z-index: 1;
                margin-bottom: 2rem;
                /* Espaço antes do rodapé */
            }

            footer.fixed-bottom {
                position: fixed;
                bottom: 0;
                width: 100%;
                z-index: 1050;
                /* Mantém abaixo dos dropdowns */
            }
        </style>
    </head>

    <body>



        <div class="topbar">
            <a href="./pag/logout.php" class="btn btn-danger" id="logout-btn">Logout</a>
        </div>

        <div class="sidebar">
            <div>
                <h2><img src="img/logo.png" alt="Logo" class="logo" width="40">Project Manager</h2>
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><?php echo htmlspecialchars($_SESSION['user']['User_Name'] ?? 'Usuário'); ?></h4>
                    <button class="btn btn-light btn-sm" id="settings-btn" title="Perfil">
                        <i class="fas fa-user"></i>
                    </button>
                </div>

                <?php if ($_SESSION['user']['Tipo_User'] != 4): ?>
                    <hr>
                    <p><a id="infobox-link">Dashboard</a></p>
                    <button class="btn btn-primary w-100 mt-3" id="create-project">Novo Projeto</button>
                    <hr>
                    <h5>Projetos</h5>
                    <ul class="list-unstyled" id="projects-list">
                        <!-- Projetos serão carregados aqui via JavaScript -->
                    </ul>
                    <hr>
                    <h5> Tarefas</h5>
                    <div id="user-tasks-container">
                        <!-- Tarefas serão carregadas aqui via JavaScript -->
                    </div>
                <?php else: ?>
                    <hr>
                    <p><a href="backoffice.php" class="text-white">Backoffice Admin</a></p>
                <?php endif; ?>
            </div>

        </div>

        <div class="content">
            <!-- Conteúdo será carregado aqui -->
        </div>

        <div class="footer"></div>

        <script>
            // Funções para carregar conteúdo
            function loadfooter() {
                fetch('pag/footer.html')
                    .then(response => response.text())
                    .then(data => document.querySelector('.footer').innerHTML = data)
                    .catch(error => console.error('Erro ao carregar o footer:', error));
            }

            function loadInfoBox() {
                fetch('php/infobox.php')
                    .then(response => response.text())
                    .then(data => document.querySelector('.content').innerHTML = data)
                    .catch(error => console.error('Erro ao carregar a InfoBox:', error));
            }

            function loadTaskDetails(taskId) {
                // First validate the taskId
                if (!taskId || isNaN(taskId)) {
                    console.error('Invalid task ID:', taskId);
                    document.querySelector('.content').innerHTML = `
            <div class="alert alert-danger">ID de tarefa inválido</div>
        `;
                    return;
                }

                // Show loading spinner
                document.querySelector('.content').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <p class="mt-2">Carregando tarefa...</p>
        </div>
    `;

                fetch(`./php/TaskDetails.php?task_id=${taskId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!data || !data.success) {
                            throw new Error(data.error || 'Dados inválidos recebidos do servidor');
                        }
                        renderTaskDetails(data.data);
                    })
                    .catch(error => {
                        console.error('Erro ao carregar detalhes da tarefa:', error);
                        document.querySelector('.content').innerHTML = `
                <div class="alert alert-danger">
                    Erro ao carregar detalhes da tarefa: ${error.message}
                </div>
            `;
                    });
            }

            function renderTaskDetails(taskData) {
                // Show loading spinner
                document.querySelector('.content').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <p class="mt-2">Carregando detalhes da tarefa...</p>
        </div>
    `;

                // Prepare form data to send to the template
                const formData = new FormData();
                formData.append('task_id', taskData.id);
                formData.append('project_id', taskData.project_id);
                formData.append('is_responsible', taskData.is_responsible || false);

                fetch(`./pag/Task-details.php?id=${taskData.id}`, {
                    method: 'POST',
                    body: formData
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Erro ao carregar template');
                        return response.text();
                    })
                    .then(html => {
                        document.querySelector('.content').innerHTML = html;

                        // Small delay to ensure DOM is ready
                        setTimeout(() => {
                            // Set basic task info
                            const setValue = (id, value, defaultValue = '') => {
                                const el = document.getElementById(id);
                                if (el) el.value = value || defaultValue;
                            };

                            setValue('task-name', taskData.name, "Sem nome");
                            setValue('task-description', taskData.description, "Sem descrição");
                            setValue('task-responsible', taskData.responsible_id, "Não definido");
                            setValue('task-start-date', taskData.start_date, "Não definida");
                            setValue('task-end-date', taskData.end_date, "Não definida");
                            setValue('task-status', taskData.status, "Não definido");

                            // Set project name
                            const projectNameEl = document.getElementById('task-project-name');
                            if (projectNameEl) {
                                projectNameEl.textContent = taskData.project_name || "Projeto não encontrado";
                            }

                            // Set up project link
                            const projectLink = document.getElementById('project-link');
                            if (projectLink) {
                                projectLink.addEventListener('click', () => loadProjectDetails(taskData.project_id));
                            }

                            // Load teams, attachments, and comments
                            renderTaskTeams(taskData.teams || []);
                            renderTaskAttachments(taskData.attachments || []);
                            renderTaskComments(taskData.comments || []);

                            // Carrega os eventos da tarefa
                            td_carrega_eventos();

                        }, 50);
                    })
                    .catch(error => {
                        console.error('Erro:', error);
                        document.querySelector('.content').innerHTML = `
            <div class="alert alert-danger">
                Erro ao carregar detalhes da tarefa: ${error.message}
            </div>
        `;
                    });
            }



            function renderTaskTeams(teams) {
                const teamsContainer = document.getElementById('task-teams-list');
                if (!teamsContainer) return;

                teamsContainer.innerHTML = '';

                if (teams.length === 0) {
                    teamsContainer.innerHTML = '<li class="text-muted">Nenhuma equipa associada</li>';
                    return;
                }

                teams.forEach(team => {
                    const li = document.createElement('li');
                    li.textContent = team.name;
                    teamsContainer.appendChild(li);
                });
            }

            function renderTaskAttachments(attachments) {
                const attachmentsContainer = document.getElementById('task-attachments-list');
                if (!attachmentsContainer) return;

                attachmentsContainer.innerHTML = '';

                if (attachments.length === 0) {
                    attachmentsContainer.innerHTML = '<li class="text-muted">Nenhum anexo encontrado</li>';
                    return;
                }

                attachments.forEach(attachment => {
                    const li = document.createElement('li');
                    li.innerHTML = `
            <a href="uploads/${attachment.file_path}" target="_blank">
                ${attachment.original_name}
            </a>
        `;
                    attachmentsContainer.appendChild(li);
                });
            }

            function renderTaskComments(comments) {
                const commentsContainer = document.getElementById('task-comments-list');
                if (!commentsContainer) return;

                commentsContainer.innerHTML = '';

                if (comments.length === 0) {
                    commentsContainer.innerHTML = '<li class="text-muted">Nenhum comentário encontrado</li>';
                    return;
                }

                comments.forEach(comment => {
                    const div = document.createElement('div');
                    div.className = 'comment';
                    div.innerHTML = `
            <strong>${comment.user_name}</strong>
            <p>${comment.text}</p>
            <small>${new Date(comment.created_at).toLocaleString()}</small>`;
                    commentsContainer.appendChild(div);
                });
            }

            // Função para carregar eventos das tarefas
            function td_carrega_eventos() {
                // Função para alternar modo de edição
                function toggleTaskEditMode(enable) {
                    if (enable) {
                        // Habilitar edição
                        $('#task-name').prop('readonly', false);
                        $('#task-description').prop('readonly', false);
                        $('#start-date').prop('readonly', false).attr('type', 'date');
                        $('#end-date').prop('readonly', false).attr('type', 'date');
                        $('#task-status').prop('disabled', false);

                        // Mostrar botões de atualização e cancelar
                        $('#update-task-btn').show();
                        $('#cancel-edit-btn').show();
                        $('#edit-task-btn').hide();
                    } else {
                        // Desabilitar edição
                        $('#task-name').prop('readonly', true);
                        $('#task-description').prop('readonly', true);
                        $('#start-date').prop('readonly', true).attr('type', 'text');
                        $('#end-date').prop('readonly', true).attr('type', 'text');
                        $('#task-status').prop('disabled', true);

                        // Esconder botões de atualização e cancelar
                        $('#update-task-btn').hide();
                        $('#cancel-edit-btn').hide();
                        $('#edit-task-btn').show();
                    }
                }

                // Função para atualizar tarefa
                // Função para atualizar tarefa
                function updateTask(taskId) {
                    // Validar dados antes de enviar
                    if (!taskId || isNaN(taskId)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro',
                            text: 'ID da tarefa inválido'
                        });
                        return;
                    }

                    const formData = {
                        task_id: taskId,
                        name: $('#task-name').val().trim(),
                        description: $('#task-description').val().trim(),
                        start_date: $('#start-date').val(),
                        end_date: $('#end-date').val(),
                        status: $('#task-status').val()
                    };

                    // Validação básica dos campos
                    if (!formData.name || !formData.start_date || !formData.end_date) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro',
                            text: 'Por favor, preencha todos os campos obrigatórios'
                        });
                        return;
                    }

                    // Mostrar loading
                    Swal.fire({
                        title: 'A atualizar tarefa...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Enviar para o servidor
                    $.ajax({
                        url: 'php/update-task.php',
                        type: 'POST',
                        contentType: 'application/json',
                        dataType: 'json',
                        data: JSON.stringify(formData),
                        success: function (response) {
                            Swal.close();
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    toggleTaskEditMode(false);
                                    loadTaskDetails(taskId); // Recarrega os detalhes
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: response.error || 'Erro ao atualizar tarefa'
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.close();
                            let errorMsg = 'Erro ao comunicar com o servidor';

                            // Tentar extrair mensagem de erro da resposta
                            if (xhr.responseText) {
                                try {
                                    const errorResponse = JSON.parse(xhr.responseText);
                                    errorMsg = errorResponse.error || errorMsg;
                                } catch (e) {
                                    errorMsg = xhr.responseText || errorMsg;
                                }
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: errorMsg
                            });
                            console.error('Erro detalhado:', error, xhr.responseText);
                        }
                    });
                }
                // Botão Editar
                $(document).on('click', '#edit-task-btn', function (e) {
                    e.preventDefault();
                    toggleTaskEditMode(true);
                });

                // Botão Cancelar
                $(document).on('click', '#cancel-edit-btn', function (e) {
                    e.preventDefault();
                    toggleTaskEditMode(false);
                    // Recarrega os valores originais
                    const taskId = $('#update-task-btn').data('task-id');
                    loadTaskDetails(taskId);
                });

                // Botão Atualizar
                $(document).on('click', '#update-task-btn', function (e) {
                    e.preventDefault();
                    const taskId = $(this).data('task-id');
                    updateTask(taskId);
                });

                // Botão Eliminar
                $(document).on('click', '.delete-task-btn', function () {
                    const taskId = $(this).data('task-id');

                    Swal.fire({
                        title: 'Eliminar tarefa?',
                        text: "Esta tarefa será marcada como eliminada!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Sim, marcar como eliminada!',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'A marcar como eliminada...',
                                allowOutsideClick: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            $.ajax({
                                url: 'php/delete-task.php',
                                type: 'POST',
                                dataType: 'json',
                                data: {
                                    task_id: taskId
                                },
                                success: function (response) {
                                    if (response.success) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Tarefa marcada como eliminada!',
                                            text: response.message,
                                            timer: 1500,
                                            showConfirmButton: false
                                        }).then(() => {
                                            if (response.project_id) {
                                                loadProjectDetails(response.project_id);
                                            } else {
                                                window.location.reload();
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Erro',
                                            text: response.error || 'Erro ao marcar tarefa como eliminada',
                                            confirmButtonText: 'Entendi'
                                        });
                                    }
                                },
                                error: function (xhr, status, error) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Erro',
                                        text: 'Erro ao comunicar com o servidor',
                                        confirmButtonText: 'Entendi'
                                    });
                                }
                            });
                        }
                    });
                });

                // Adicionar membro à equipe
                $(document).on('submit', '#add-member-form', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    const formData = $(this).serialize();

                    Swal.fire({
                        title: 'A adicionar membro...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: 'php/add_task_member.php',
                        type: 'POST',
                        dataType: 'json',
                        data: formData,
                        success: function (response) {
                            Swal.close();
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso!',
                                    text: response.message || 'Membro adicionado com sucesso',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: response.error || 'Erro ao adicionar membro',
                                    confirmButtonText: 'Entendi'
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.close();
                            let errorMsg = 'Erro ao comunicar com o servidor';
                            if (xhr.responseText) {
                                try {
                                    const errorResponse = JSON.parse(xhr.responseText);
                                    errorMsg = errorResponse.error || errorMsg;
                                } catch (e) {
                                    errorMsg = xhr.responseText || errorMsg;
                                }
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: errorMsg,
                                confirmButtonText: 'Entendi'
                            });
                        }
                    });
                });

                // Remover membro da equipe
                $(document).on('click', '.remove-member-btn', function () {
                    const userId = $(this).data('user-id');
                    const taskId = $(this).data('task-id');

                    Swal.fire({
                        title: 'Tem certeza?',
                        text: "Você está prestes a remover este membro da tarefa!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sim, remover!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: 'php/remove_task_member.php',
                                type: 'POST',
                                dataType: 'json',
                                data: {
                                    user_id: userId,
                                    task_id: taskId
                                },
                                success: function (response) {
                                    if (response.success) {
                                        Swal.fire(
                                            'Removido!',
                                            response.message,
                                            'success'
                                        ).then(() => {
                                            location.reload();
                                        });
                                    } else {
                                        Swal.fire(
                                            'Erro!',
                                            response.error,
                                            'error'
                                        );
                                    }
                                },
                                error: function (xhr) {
                                    let errorMsg = 'Erro ao comunicar com o servidor';
                                    try {
                                        const errorResponse = JSON.parse(xhr.responseText);
                                        errorMsg = errorResponse.error || errorMsg;
                                    } catch (e) {
                                        errorMsg = xhr.responseText || errorMsg;
                                    }
                                    Swal.fire('Erro!', errorMsg, 'error');
                                }
                            });
                        }
                    });
                });


                // Enviar anexo - versão atualizada
                document.getElementById('upload-attachment-form').addEventListener('submit', function (e) {
                    e.preventDefault();
                    const formData = new FormData(this);

                    Swal.fire({
                        title: 'A enviar anexo...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    fetch('php/upload-task-attachment.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            Swal.close();
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso!',
                                    text: data.message || 'Anexo enviado com sucesso',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    // Atualiza apenas a lista de anexos
                                    updateAttachmentsList($task_id);
                                    // Mostra a aba de anexos
                                    $('#attachments-tab').tab('show');
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: data.error || 'Erro ao enviar anexo',
                                    confirmButtonText: 'Entendi'
                                });
                            }
                        })
                        .catch(error => {
                            Swal.close();
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: 'Erro ao comunicar com o servidor',
                                confirmButtonText: 'Entendi'
                            });
                        });
                });

                // Função para atualizar a lista de anexos
                function updateAttachmentsList(taskId) {
                    const attachmentsContainer = $('#task-attachments-list');
                    if (!attachmentsContainer.length) return;

                    attachmentsContainer.html('<div class="text-center py-3"><div class="spinner-border text-primary" role="status"></div></div>');

                    $.ajax({
                        url: 'php/get-task-attachments.php',
                        type: 'GET',
                        dataType: 'json',
                        data: { task_id: taskId },
                        success: function (response) {
                            if (response.success) {
                                attachmentsContainer.empty();

                                if (response.attachments && response.attachments.length > 0) {
                                    response.attachments.forEach(attachment => {
                                        const filePath = attachment.Link_Anexo.replace('../', '');
                                        const attachmentItem = `
                            <tr>
                                <td>${attachment.Título || 'Sem título'}</td>
                                <td>${attachment.Descrição || '-'}</td>
                                <td>${new Date(attachment.Data_Anexo).toLocaleString()}</td>
                                <td>${attachment.User_Name}</td>
                                <td>
                                    <a href="${filePath}" class="btn btn-sm btn-primary" target="_blank" download>
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </td>
                            </tr>
                        `;
                                        attachmentsContainer.append(attachmentItem);
                                    });
                                } else {
                                    attachmentsContainer.html('<tr><td colspan="5" class="text-center">Nenhum anexo encontrado</td></tr>');
                                }
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: response.error || 'Erro ao carregar anexos',
                                    confirmButtonText: 'Entendi'
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: 'Erro ao comunicar com o servidor',
                                confirmButtonText: 'Entendi'
                            });
                        }
                    });
                }

                // Função auxiliar para formatar a data
                function formatDate(dateString) {
                    if (!dateString) return '';
                    const date = new Date(dateString);
                    return date.toLocaleDateString('pt-PT') + ' ' + date.toLocaleTimeString('pt-PT');
                }

                // Adicionar comentário
                $(document).on('submit', '#add-comment-form', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    // Obter dados do formulário
                    var formData = $(this).serialize();

                    // Mostrar loader
                    Swal.fire({
                        title: 'A enviar comentário...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: 'php/add_task_comment.php', // Alterado para o endpoint de tarefas
                        type: 'POST',
                        data: formData,
                        dataType: 'json',
                        success: function (result) {
                            Swal.close();

                            if (result.success) {
                                // 1. Adicionar o novo comentário à lista
                                const commentsContainer = $('#comments-container');
                                const isCurrentUser = result.is_current_user;

                                const commentHtml = `
                    <div class="mb-1 ${isCurrentUser ? 'text-end' : ''}">
                        <div class="d-flex ${isCurrentUser ? 'justify-content-end' : 'justify-content-start'}">
                            <div class="${isCurrentUser ? 'bg-light text-black' : 'bg-light'} p-2 rounded" style="max-width: 90%;">
                                <small class="d-block fw-bold">${result.user_name}</small>
                                <small class="d-block fw-normal">${result.comment_text}</small>
                                <small class="d-block fw-lighter fst-italic">${new Date().toLocaleString()}</small>
                            </div>
                        </div>
                    </div>
                `;

                                commentsContainer.append(commentHtml);

                                // 2. Limpar o campo de texto
                                $('#comment-text').val('');

                                // 3. Rolagem automática para o fundo
                                commentsContainer.scrollTop(commentsContainer[0].scrollHeight);

                                // 4. Feedback ao usuário
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso',
                                    text: 'Comentário enviado com sucesso!',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            } else {
                                throw new Error(result.error || 'Erro ao enviar comentário');
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.close();
                            try {
                                // Tentar parsear o responseText caso o servidor tenha retornado um JSON de erro
                                const errorResponse = JSON.parse(xhr.responseText);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: errorResponse.error || 'Erro no servidor'
                                });
                            } catch (e) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: 'Erro ao comunicar com o servidor: ' + error
                                });
                            }
                        }
                    });
                });

                // Inicializar abas Bootstrap
                $('#taskTabs button').click(function (e) {
                    e.preventDefault();
                    $(this).tab('show');
                });
            }



            //função carregar projetos
            function loadProjectDetails(projectId) {
                console.log("Clicou no projeto ID:", projectId);

                // Mostra feedback visual imediatamente
                document.querySelector('.content').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <p class="mt-2">Carregando projeto...</p>
        </div>
    `;

                fetch(`php/GetProjectDetails.php?id=${projectId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Projeto não encontrado');
                        return response.json();
                    })
                    .then(data => {
                        if (!data.success) throw new Error(data.error || 'Erro nos dados');

                        // Carrega o template
                        fetch(`pag/Project-details.php?project_id=${projectId}`)
                            .then(response => response.text())
                            .then(html => {
                                document.querySelector('.content').innerHTML = html;

                                // Preenche os dados do projeto
                                const project = data.data;

                                // Informações básicas
                                document.getElementById('project-name').textContent = project.name || "Sem nome";
                                document.getElementById('project-description').textContent = project.description || "Sem descrição";
                                document.getElementById('project-responsible').textContent = project.responsible || "Não definido";

                                // Datas
                                document.getElementById('project-start-date').textContent = project.start_date || "Não definida";
                                document.getElementById('project-end-date').textContent = project.end_date || "Não definida";

                                // Prioridade
                                const priorityBadge = document.getElementById('project-priority');
                                if (project.priority) {
                                    priorityBadge.textContent = project.priority.name;
                                    priorityBadge.style.backgroundColor = project.priority.color;
                                } else {
                                    priorityBadge.textContent = "Não definida";
                                    priorityBadge.style.backgroundColor = "#cccccc";
                                }

                                // Equipas
                                const teamsList = document.getElementById('project-teams');
                                teamsList.innerHTML = '';

                                if (project.teams && project.teams.length > 0) {
                                    project.teams.forEach(team => {
                                        const li = document.createElement('li');
                                        li.textContent = team.name;
                                        teamsList.appendChild(li);
                                    });
                                } else {
                                    const li = document.createElement('li');
                                    li.textContent = 'Nenhuma equipa definida';
                                    li.className = 'text-muted';
                                    teamsList.appendChild(li);
                                }

                                // Anexos (precisa ser implementado no backend)
                                const attachmentsList = document.getElementById('project-attachments');
                                attachmentsList.innerHTML = '<li>Carregando anexos...</li>';

                                // Adiciona evento ao botão de fechar
                                document.querySelector('.close-modal')?.addEventListener('click', loadInfoBox);

                                $(document).on('click', '.task-link', function (e) {
                                    e.preventDefault();
                                    console.log("Link clicado, carregando detalhes da tarefa...");
                                    const taskId = new URL(this.href).searchParams.get('task_id');
                                    console.log("ID da tarefa:", taskId);
                                    loadTaskDetails(taskId);
                                });

                                $(document).on('click', '#edit-project-btn', function () {
                                    alert("jkasdjkahd");
                                    toggleEditMode(true);
                                });


                                // Ouvinte de eventos para as abas
                                document.querySelectorAll('#projectTabs button').forEach(tab => {
                                    tab.addEventListener('click', (event) => {
                                        const tabId = event.target.getAttribute('data-bs-target');
                                        console.log(`Tab ${tabId} ativada`);
                                        // Aqui você pode carregar conteúdo dinâmico se necessário
                                    });
                                });


                            });


                        pd_carrega_eventos();
                    }
                    )
                    .catch(error => {
                        console.error("Erro:", error);
                        document.querySelector('.content').innerHTML = `
                <div class="alert alert-danger">
                    Falha ao carregar projeto: ${error.message}
                </div>
            `;
                    });
            }




            function pd_carrega_eventos() {
                // Botão Editar
                $(document).on('click', '#edit-project-btn', function (e) {
                    e.preventDefault();
                    toggleEditMode(true);
                });

                // Função para eliminar projeto
                $(document).on('click', '.delete-project-btn', function () {
                    const projectId = $(this).data('project-id');

                    Swal.fire({
                        title: 'Eliminar projeto?',
                        text: "Este projeto será marcado como eliminado!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Sim, marcar como eliminado!',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'A marcar como eliminado...',
                                allowOutsideClick: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            $.ajax({
                                url: 'php/delete-project.php',
                                type: 'POST',
                                dataType: 'json',
                                data: {
                                    project_id: projectId
                                },
                                success: function (response) {
                                    if (response.success) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Projeto marcado como eliminado!',
                                            text: response.message,
                                            timer: 1500,
                                            showConfirmButton: false
                                        }).then(() => {
                                            // Redireciona para a página especificada no response
                                            window.location.href = response.redirect || 'index.php';
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Erro',
                                            text: response.error || 'Erro ao marcar projeto como eliminado',
                                            confirmButtonText: 'OK'
                                        });
                                    }
                                },
                                error: function (xhr, status, error) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Erro',
                                        text: 'Erro ao comunicar com o servidor',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            });
                        }
                    });
                });

                // Botão Cancelar
                $(document).on('click', '#cancel-edit-btn', function (e) {
                    e.preventDefault();
                    toggleEditMode(false);
                });


                // Clique em tarefas
                $(document).on('click', 'td[onclick^="loadTaskDetails"]', function () {
                    const taskId = $(this).attr('onclick').match(/\d+/)[0];
                    loadTaskDetails(taskId);
                });

                // Inicializar abas Bootstrap
                $('#projectTabs button').click(function (e) {
                    e.preventDefault();
                    $(this).tab('show');
                });

                $(document).on('submit', '#upload-attachment-form', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    var formData = new FormData(this);
                    var projectId = $('#project-id').val();

                    Swal.fire({
                        title: 'A enviar anexo...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: 'php/upload_attachment.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        success: function (response) {
                            if (typeof response === 'string') {
                                try {
                                    response = JSON.parse(response);
                                } catch (e) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Erro',
                                        text: 'Resposta inválida do servidor'
                                    });
                                    return;
                                }
                            }

                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso!',
                                    html: `<p>${response.message}</p>`,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    // Atualizar lista de anexos e mostrar a aba
                                    updateAttachmentsList(projectId);
                                    $('#attachments-tab').tab('show');
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: response.error || 'Erro ao enviar o anexo'
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.close();
                            let errorMsg = 'Erro ao comunicar com o servidor';
                            if (xhr.responseText) {
                                try {
                                    const errorResponse = JSON.parse(xhr.responseText);
                                    errorMsg = errorResponse.error || errorMsg;
                                } catch (e) {
                                    errorMsg = xhr.responseText || errorMsg;
                                }
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: errorMsg
                            });
                        }
                    });
                });

                function updateAttachmentsList(projectId) {
                    // Verificar se o container existe
                    const attachmentsContainer = $('#attachments-list');
                    if (!attachmentsContainer.length) {
                        console.error('Container de anexos não encontrado');
                        return;
                    }

                    // Mostrar loading
                    attachmentsContainer.html('<div class="text-center py-3"><div class="spinner-border text-primary" role="status"></div></div>');

                    // Buscar anexos atualizados
                    fetch(`php/get_attachments.php?project_id=${projectId}`)
                        .then(response => {
                            if (!response.ok) throw new Error('Erro ao carregar anexos');
                            return response.json();
                        })
                        .then(data => {
                            if (!data.success) {
                                throw new Error(data.error || 'Erro ao carregar anexos');
                            }

                            attachmentsContainer.empty();

                            if (!data.attachments || data.attachments.length === 0) {
                                attachmentsContainer.html('<li class="text-muted">Nenhum anexo encontrado</li>');
                                return;
                            }

                            // Adicionar cada anexo à lista
                            data.attachments.forEach(attachment => {
                                const attachmentItem = `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <a href="uploads/${attachment.file_path}" target="_blank" class="text-decoration-none">
                                <i class="fas fa-file me-2"></i>${attachment.original_name}
                            </a>
                            <small class="d-block text-muted">Enviado em: ${new Date(attachment.upload_date).toLocaleString()}</small>
                        </div>
                        <button class="btn btn-sm btn-outline-danger delete-attachment" 
                                data-attachment-id="${attachment.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </li>
                `;
                                attachmentsContainer.append(attachmentItem);
                            });
                        })
                        .catch(error => {
                            console.error('Erro ao atualizar anexos:', error);
                            attachmentsContainer.html(`<div class="alert alert-danger">${error.message}</div>`);
                        });
                }

                $(document).on('submit', '#add-comment-form', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    // Obter dados do formulário
                    var formData = $(this).serialize();

                    // Mostrar loader
                    Swal.fire({
                        title: 'A enviar comentário...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: 'php/add_project_comment.php',
                        type: 'POST',
                        data: formData,
                        dataType: 'json', // Adicione esta linha para garantir que jQuery interprete a resposta como JSON
                        success: function (result) { // Recebe diretamente o objeto, não precisa fazer parse
                            Swal.close();

                            if (result.success) {
                                // 1. Adicionar o novo comentário à lista
                                const commentsContainer = $('#comments-container');
                                const isCurrentUser = result.is_current_user;

                                const commentHtml = `
                    <div class="mb-1 ${isCurrentUser ? 'text-end' : ''}">
                        <div class="d-flex ${isCurrentUser ? 'justify-content-end' : 'justify-content-start'}">
                            <div class="${isCurrentUser ? 'bg-light text-black' : 'bg-light'} p-2 rounded" style="max-width: 90%;">
                                <small class="d-block fw-bold">${result.user_name}</small>
                                <small class="d-block fw-normal">${result.comment_text}</small>
                                <small class="d-block fw-lighter fst-italic">${new Date().toLocaleString()}</small>
                            </div>
                        </div>
                    </div>
                `;

                                commentsContainer.append(commentHtml);

                                // 2. Limpar o campo de texto
                                $('#comment-text').val('');

                                // 3. Rolagem automática para o fundo
                                commentsContainer.scrollTop(commentsContainer[0].scrollHeight);

                                // 4. Feedback ao usuário
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso',
                                    text: 'Comentário enviado com sucesso!',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            } else {
                                throw new Error(result.error || 'Erro ao enviar comentário');
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.close();
                            try {
                                // Tentar parsear o responseText caso o servidor tenha retornado um JSON de erro
                                const errorResponse = JSON.parse(xhr.responseText);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: errorResponse.error || 'Erro no servidor'
                                });
                            } catch (e) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: 'Erro ao comunicar com o servidor: ' + error
                                });
                            }
                        }
                    });
                });



                // Adicionar membro à equipa
                $(document).on('submit', '#add-member-form', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    var formData = $(this).serialize();

                    Swal.fire({
                        title: 'A adicionar membro...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Para adicionar membro
                    $.ajax({
                        url: 'php/add_project_member.php',
                        type: 'POST',
                        data: formData,
                        dataType: 'json', // Força a interpretação como JSON
                        success: function (response) {
                            Swal.close();

                            // Verifica se já é um objeto (quando dataType: 'json' é usado)
                            const result = typeof response === 'string' ?
                                tryParseJSON(response) : response;

                            if (result && result.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso!',
                                    text: result.message,
                                    willClose: () => {
                                        const projectId = $('input[name="project_id"]').val();
                                        loadProjectDetails(projectId);
                                        $('#team-tab').tab('show');
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: (result && result.error) || 'Erro ao adicionar membro'
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.close();
                            let errorMsg = 'Erro ao comunicar com o servidor';
                            if (xhr.responseText) {
                                try {
                                    const errorResponse = JSON.parse(xhr.responseText);
                                    errorMsg = errorResponse.error || errorMsg;
                                } catch (e) {
                                    errorMsg = xhr.responseText || errorMsg;
                                }
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: errorMsg
                            });
                        }
                    });

                    // Função auxiliar para parse seguro
                    function tryParseJSON(jsonString) {
                        try {
                            return JSON.parse(jsonString);
                        } catch (e) {
                            return null;
                        }
                    }
                });

                // Remover membro da equipa
                $(document).on('click', '.remove-member-btn', function () {
                    const userId = $(this).data('user-id');
                    const projectId = $(this).data('project-id');

                    Swal.fire({
                        title: 'Tem certeza?',
                        text: "Você está prestes a remover este membro do projeto!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Sim, remover!',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'A remover membro...',
                                allowOutsideClick: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            $.ajax({
                                url: 'php/remove_project_member.php',
                                type: 'POST',
                                dataType: 'json', // Esperamos JSON como resposta
                                data: {
                                    user_id: userId,
                                    project_id: projectId
                                },
                                success: function (response) {
                                    Swal.close();

                                    // Verifica se response já é objeto (devido ao dataType: 'json')
                                    const result = (typeof response === 'string') ?
                                        JSON.parse(response) : response;

                                    if (result.success) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Sucesso!',
                                            text: result.message,
                                            willClose: () => {
                                                loadProjectDetails(projectId);
                                                $('#team-tab').tab('show');
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Erro',
                                            text: result.error || 'Erro ao remover membro'
                                        });
                                    }
                                },
                                error: function (xhr, status, error) {
                                    Swal.close();
                                    let errorMsg = 'Erro ao comunicar com o servidor';

                                    // Tenta extrair mensagem de erro da resposta
                                    if (xhr.responseText) {
                                        try {
                                            const errorResponse = JSON.parse(xhr.responseText);
                                            errorMsg = errorResponse.error || errorMsg;
                                        } catch (e) {
                                            errorMsg = xhr.responseText || errorMsg;
                                        }
                                    }

                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Erro',
                                        text: errorMsg
                                    });
                                }
                            });
                        }
                    });
                });

                // Mostrar/ocultar formulário de criação de tarefa
                $(document).on('click', '#show-create-task-form', function () {
                    $('#create-task-form-container').show();
                    $(this).hide();
                });



                // Validação de datas e envio do formulário de tarefa
                $(document).on('submit', '#create-task-form', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    // Desativar botão durante o processamento
                    const submitBtn = $(this).find('button[type="submit"]');
                    const originalText = submitBtn.html();
                    submitBtn.html('<i class="fas fa-spinner fa-spin me-1"></i> Criando...');
                    submitBtn.prop('disabled', true);

                    // Coletar dados do formulário
                    const formData = {
                        project_id: $('#project-id').val(),
                        name: $('#task-name').val().trim(),
                        description: $('#description').val().trim(),
                        start_date: $('#start-date').val(),
                        end_date: $('#end-date').val(),
                        responsible_id: $('#task-responsible').val(),
                        status_id: $('#task-status').val()
                    };

                    // Validações client-side
                    const errors = [];

                    if (!formData.name) errors.push("O nome da tarefa é obrigatório");
                    if (!formData.description) errors.push("A descrição é obrigatória");
                    if (!formData.start_date) errors.push("A data de início é obrigatória");
                    if (!formData.end_date) errors.push("A data de término é obrigatória");

                    if (formData.start_date && formData.end_date) {
                        const startDate = new Date(formData.start_date);
                        const endDate = new Date(formData.end_date);

                        if (startDate > endDate) {
                            errors.push("A data de término não pode ser anterior à data de início");
                        }
                    }

                    // Se houver erros, mostrar e abortar
                    if (errors.length > 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro de Validação',
                            html: errors.join('<br>'),
                        });
                        submitBtn.html(originalText);
                        submitBtn.prop('disabled', false);
                        return;
                    }

                    // Enviar para o servidor
                    fetch('./php/CreateTaskHandler.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso!',
                                    text: data.message,
                                    willClose: () => {
                                        const form = document.getElementById('create-task-form');
                                        if (form) {
                                            form.reset();
                                        }
                                        $('#create-task-form-container').hide();
                                        $('#show-create-task-form').show();
                                        loadProjectDetails(formData.project_id);
                                    }
                                });
                            } else {
                                throw new Error(data.message || 'Erro desconhecido');
                            }
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: error.message,
                            });
                        })
                        .finally(() => {
                            submitBtn.html(originalText);
                            submitBtn.prop('disabled', false);
                        });
                });

                // Validação em tempo real das datas
                $(document).on('change', '#start-date, #end-date', function () {
                    const startDate = new Date($('#start-date').val());
                    const endDate = new Date($('#end-date').val());

                    if ($('#start-date').val() && $('#end-date').val() && startDate > endDate) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data inválida',
                            text: 'A data de término não pode ser anterior à data de início',
                        });
                        $('#end-date').val('');
                    }
                });
            }



            // Função para alternar modo de edição
            function toggleEditMode(enable) {
                if (enable) {
                    // Enable editing
                    $('#project-name').prop('readonly', false);
                    $('#project-description').prop('readonly', false);
                    $('#start-date').prop('readonly', false);
                    $('#end-date').prop('readonly', false);
                    $('#priority').prop('disabled', false);
                    $('#project-status').prop('disabled', false);
                    $('#project-manager').prop('disabled', false);

                    // Show update and cancel buttons
                    $('#update-project-btn').show();
                    $('#cancel-edit-btn').show();
                    $('#edit-project-btn').hide();
                } else {
                    // Disable editing
                    $('#project-name').prop('readonly', true);
                    $('#project-description').prop('readonly', true);
                    $('#start-date').prop('readonly', true);
                    $('#end-date').prop('readonly', true);
                    $('#priority').prop('disabled', true);
                    $('#project-status').prop('disabled', true);
                    $('#project-manager').prop('disabled', true);

                    // Hide update and cancel buttons
                    $('#update-project-btn').hide();
                    $('#cancel-edit-btn').hide();
                    $('#edit-project-btn').show();
                }
            }

            function updateProject(projectId) {
                // Obter dados do formulário
                const formData = {
                    name: $('#project-name').val(),
                    description: $('#project-description').val(),
                    start_date: $('#start-date').val(),
                    end_date: $('#end-date').val(),
                    status_id: $('#project-status').val(),
                    priority_id: $('#priority').val()
                };

                // Validar dados
                if (!formData.name || !formData.start_date || !formData.end_date) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Por favor, preencha todos os campos obrigatórios'
                    });
                    return;
                }

                // Mostrar loader
                Swal.fire({
                    title: 'Atualizando projeto...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Enviar requisição AJAX
                $.ajax({
                    url: 'php/UpdateProjectHandler.php',
                    type: 'POST',
                    data: JSON.stringify({
                        project_id: projectId,
                        ...formData
                    }),
                    contentType: 'application/json',
                    success: function (response) {
                        Swal.close();

                        // Tentar analisar a resposta mesmo que não seja JSON puro
                        try {
                            // Remover possíveis espaços e caracteres extras
                            const cleanedResponse = response.trim();

                            // Verificar se começa com { e termina com } (JSON)
                            let result;
                            if (cleanedResponse.startsWith('{') && cleanedResponse.endsWith('}')) {
                                result = JSON.parse(cleanedResponse);
                            } else {
                                // Se não for JSON válido, mas a atualização funcionou, criar um objeto de sucesso
                                result = { success: true, message: 'Projeto atualizado com sucesso' };
                            }

                            if (result.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso!',
                                    text: result.message,
                                    willClose: () => {
                                        toggleEditMode(false);
                                        loadProjectDetails(projectId);
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: result.message || 'Erro ao atualizar o projeto'
                                });
                            }
                        } catch (e) {
                            // Se houver erro ao analisar, mas a atualização funcionou, considerar como sucesso
                            Swal.fire({
                                icon: 'success',
                                title: 'Sucesso!',
                                text: 'Projeto atualizado com sucesso',
                                willClose: () => {
                                    toggleEditMode(false);
                                    loadProjectDetails(projectId);
                                }
                            });
                            console.error('Erro ao analisar resposta:', e, 'Resposta:', response);
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro',
                            text: 'Erro ao comunicar com o servidor: ' + error
                        });
                    }
                });
            }

            //função delete projeto.
            function deleteProject(projectId) {
                Swal.fire({
                    title: 'Tem certeza?',
                    text: "Você não poderá reverter esta ação!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sim, eliminar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Mostrar loader
                        Swal.fire({
                            title: 'Eliminar projeto...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Enviar requisição DELETE
                        $.ajax({
                            url: 'php/DeleteProject.php',
                            type: 'DELETE',
                            data: { id: projectId },
                            success: function (response) {
                                Swal.close();
                                try {
                                    const result = JSON.parse(response);
                                    if (result.success) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Deletado!',
                                            text: result.message,
                                            willClose: () => {
                                                // Redirecionar para a lista de projetos
                                                window.location.href = 'index.php';
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Erro',
                                            text: result.message || 'Erro ao deletar projeto'
                                        });
                                    }
                                } catch (e) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Erro',
                                        text: 'Resposta inválida do servidor'
                                    });
                                }
                            },
                            error: function (xhr, status, error) {
                                Swal.close();
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: 'Erro ao comunicar com o servidor: ' + error
                                });
                            }
                        });
                    }
                });
            }

            // Função principal para carregar projetos e tarefas
            function loadProjects() {
                fetch('php/FetchProjects.php')
                    .then(response => response.json())
                    .then(data => {
                        const projectsList = document.getElementById('projects-list');
                        projectsList.innerHTML = '';

                        // Filtrar projetos que não estão eliminados (ID_Estado ≠ 3)
                        const activeProjects = data.projects.filter(project => project.status_id != 3);

                        if (activeProjects.length === 0) {
                            projectsList.innerHTML = '<li class="text-muted">Nenhum projeto ativo encontrado</li>';
                            return;
                        }

                        activeProjects.forEach(project => {
                            const projectItem = document.createElement('li');
                            projectItem.className = 'project-item my-2';

                            projectItem.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="javascript:void(0);" 
                           class="project-link text-white" 
                           data-project-id="${project.id}"
                           style="text-decoration: none; cursor: pointer;">
                            ${project.name}
                        </a>
                    </div>
                `;

                            projectsList.appendChild(projectItem);
                        });

                        // Restante do código permanece o mesmo...
                        document.getElementById('projects-list').addEventListener('click', function (e) {
                            const projectLink = e.target.closest('.project-link');
                            if (projectLink) {
                                loadProjectDetails(projectLink.getAttribute('data-project-id'));
                            }
                        });
                    })
                    .catch(error => {
                        console.error('Erro:', error);
                        projectsList.innerHTML = `<li class="text-danger">${error.message}</li>`;
                    });
            }
            function toggleProjectTasks(projectId, button) {
                const tasksList = document.getElementById(`tasks-list-${projectId}`);
                const isHidden = tasksList.style.display === 'none';

                // Alternar visualização imediatamente
                tasksList.style.display = isHidden ? 'block' : 'none';
                button.innerHTML = isHidden ? '&#x25B2;' : '&#x25BC;';

                // Se estiver sendo mostrado, carregue as tarefas
                if (isHidden) {
                    tasksList.innerHTML = '<li class="text-muted">Carregando tarefas...</li>';

                    fetch(`php/FetchTask.php?project_id=${projectId}`)
                        .then(response => {
                            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                            return response.json();
                        })
                        .then(data => {
                            console.log("Resposta recebida:", data); // Para depuração

                            if (data.error) {
                                throw new Error(data.error);
                            }

                            if (data.message) {
                                tasksList.innerHTML = `<li class="text-muted">${data.message}</li>`;
                                return;
                            }

                            if (!Array.isArray(data)) {
                                throw new Error('Formato de dados inválido');
                            }

                            tasksList.innerHTML = '';

                            if (data.length === 0) {
                                tasksList.innerHTML = '<li class="text-muted">Nenhuma tarefa encontrada</li>';
                                return;
                            }

                            data.forEach(task => {
                                const taskItem = document.createElement('li');
                                taskItem.className = 'my-1';
                                taskItem.innerHTML = `
                        <a href="#" class="task-link text-white" 
                           onclick="loadTaskDetails(${task.id})"
                           style="text-decoration: none;">
                            ${task.name}
                        </a>
                    `;
                                tasksList.appendChild(taskItem);
                            });
                        })
                        .catch(error => {
                            console.error('Erro ao carregar tarefas:', error);
                            tasksList.innerHTML = `<li class="text-danger">Erro: ${error.message}</li>`;
                        });
                }
            }
            // Event listeners quando o DOM estiver carregado
            document.addEventListener('DOMContentLoaded', function () {
                try {
                    loadProjects();
                    loadUserTasks();
                    loadInfoBox();
                    loadfooter();


                    document.getElementById('infobox-link')?.addEventListener('click', loadInfoBox);

                    document.getElementById('create-project')?.addEventListener('click', function () {
                        fetch('pag/Createproject.php')
                            .then(response => response.text())
                            .then(data => {
                                document.querySelector('.content').innerHTML = data;

                                // Adiciona um listener para o formulário de criação
                                document.getElementById('project-form')?.addEventListener('submit', function (e) {
                                    e.preventDefault();

                                    const submitBtn = this.querySelector('button[type="submit"]');
                                    const originalText = submitBtn.innerHTML;
                                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Criando...';
                                    submitBtn.disabled = true;

                                    // Coletar dados
                                    const formData = {
                                        name: document.getElementById('project-name').value.trim(),
                                        description: document.getElementById('description').value.trim(),
                                        start_date: document.getElementById('start-date').value,
                                        end_date: document.getElementById('end-date').value,
                                        priority_id: document.getElementById('priority').value,
                                        state_id: document.getElementById('state').value,
                                        team_id: [] // Array vazio ou pode adicionar lógica para membros se necessário
                                    };
                                    // Enviar para o servidor
                                    fetch('php/CreateProjectHandler.php', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                        },
                                        body: JSON.stringify(formData)
                                    })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                Swal.fire({
                                                    icon: 'success',
                                                    title: 'Sucesso!',
                                                    text: 'Projeto criado com sucesso!',
                                                    confirmButtonText: 'OK'
                                                }).then(() => {
                                                    loadProjects(); // Atualiza a lista na sidebar
                                                    loadInfoBox();  // Recarrega o dashboard
                                                });
                                            } else {
                                                throw new Error(data.message || 'Erro ao criar projeto');
                                            }
                                        })
                                        .catch(error => {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Erro',
                                                text: error.message,
                                            });
                                        })
                                        .finally(() => {
                                            submitBtn.innerHTML = originalText;
                                            submitBtn.disabled = false;
                                        });
                                });
                            })
                            .catch(error => {
                                console.error('Erro ao carregar a criação do projeto:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: 'Não foi possível carregar o formulário de criação',
                                });
                            });
                    });

                    document.getElementById('settings-btn')?.addEventListener('click', function () {
                        fetch('pag/Settings.php')
                            .then(response => response.text())
                            .then(data => {
                                document.querySelector('.content').innerHTML = data;
                                // Garante que os valores estão atualizados
                                document.getElementById('firstname').value = '<?php echo addslashes($_SESSION["user"]["User_Name"] ?? $_SESSION["user_name"] ?? ""); ?>';
                                document.getElementById('inputEmail').value = '<?php echo addslashes($_SESSION["user"]["Email"] ?? $_SESSION["user_email"] ?? ""); ?>';
                            })
                            .catch(error => console.error('Erro ao carregar as configurações:', error));
                    });


                } catch (error) {
                    console.error("Erro ao inicializar o script:", error);
                }

                document.addEventListener('submit', function (e) {
                    if (e.target && e.target.id === 'settings-form') {
                        e.preventDefault();

                        const form = e.target;
                        const newPassword = document.getElementById('inputPasswordNew').value;
                        const confirmPassword = document.getElementById('inputPasswordConfirm').value;
                        const oldPassword = document.getElementById('inputPasswordOld').value;

                        // Basic validation
                        if (newPassword !== confirmPassword) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: 'As senhas não coincidem!'
                            });
                            return;
                        }

                        // Check if password is being changed
                        if (newPassword || oldPassword) {
                            if (!oldPassword) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: 'Por favor, insira a senha atual para alterar a senha'
                                });
                                return;
                            }

                            if (newPassword.length < 8) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: 'A senha deve ter pelo menos 8 caracteres'
                                });
                                return;
                            }
                        }

                        // Show loading
                        Swal.fire({
                            title: 'A atualizar configurações...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Use FormData to send the form
                        const formData = new FormData(form);

                        fetch('php/update_settings.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (data.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Sucesso!',
                                        text: data.message,
                                        willClose: () => {
                                            // Update user name in sidebar if changed
                                            if (data.user && data.user.User_Name) {
                                                const userNameElement = document.querySelector('.sidebar h4');
                                                if (userNameElement) {
                                                    userNameElement.textContent = data.user.User_Name;
                                                }
                                            }
                                        }
                                    });
                                } else {
                                    throw new Error(data.error || 'Erro ao atualizar configurações');
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: error.message
                                });
                            });
                    }
                });
            });





            function loadUserTasks() {
                fetch('php/FetchUserTasks.php')
                    .then(response => response.json())
                    .then(data => {
                        const tasksContainer = document.querySelector('.sidebar h5:last-of-type').nextElementSibling;
                        if (!tasksContainer) {
                            tasksContainer = document.createElement('div');
                            tasksContainer.className = 'task-list';
                            document.querySelector('.sidebar').appendChild(tasksContainer);
                        }

                        tasksContainer.innerHTML = '';

                        if (data.error) {
                            tasksContainer.innerHTML = `<p class="text-muted">${data.error}</p>`;
                            return;
                        }

                        // Filtrar tarefas que não estão eliminadas (ID_Estado ≠ 3)
                        const activeTasks = data.filter(task => task.status_id != 3);

                        if (activeTasks.length === 0) {
                            tasksContainer.innerHTML = '<p class="text-muted">Nenhuma tarefa ativa encontrada</p>';
                            return;
                        }

                        const ul = document.createElement('ul');
                        ul.className = 'list-unstyled';

                        activeTasks.forEach(task => {
                            const li = document.createElement('li');
                            li.className = 'my-1';
                            li.innerHTML = `
                    <a href="javascript:void(0);" 
                       class="task-link text-white" 
                       onclick="loadTaskDetails(${task.id})"
                       style="text-decoration: none;">
                        ${task.name}
                    </a>
                `;
                            ul.appendChild(li);
                        });

                        tasksContainer.appendChild(ul);
                    })
                    .catch(error => {
                        console.error('Erro ao carregar tarefas:', error);
                        const tasksContainer = document.querySelector('.sidebar h5:last-of-type').nextElementSibling;
                        if (tasksContainer) {
                            tasksContainer.innerHTML = `<p class="text-danger">Erro ao carregar tarefas</p>`;
                        }
                    });
            }

            function loadCreateTaskForm(projectId) {
                fetch(`pag/CreateTask.php?project_id=${projectId}`)
                    .then(response => response.text())
                    .then(data => {
                        document.querySelector('.content').innerHTML = data;
                    })
                    .catch(error => {
                        console.error('Erro ao carregar o formulário de tarefa:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro',
                            text: 'Não foi possível carregar o formulário de criação de tarefa',
                        });
                    });
            }

            function editProject(projectId, event) {
                event.stopPropagation(); // Impede que o evento propague para o elemento pai
                fetch(`pag/EditProject.php?project_id=${projectId}`)
                    .then(response => response.text())
                    .then(html => {
                        document.querySelector('.content').innerHTML = html;
                    })
                    .catch(error => console.error('Erro ao carregar edição do projeto:', error));
            }

            function deleteProject(projectId, event) {
                event.stopPropagation();
                event.preventDefault(); // Adicione esta linha

                if (confirm('Tem certeza que deseja excluir este projeto? Esta ação não pode ser desfeita.')) {
                    fetch(`php/DeleteProject.php?id=${projectId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json'
                        }
                    })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(err => {
                                    throw new Error(err.message || 'Erro ao excluir projeto');
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                alert('Projeto excluído com sucesso!');
                                loadProjects();
                                loadInfoBox();
                            } else {
                                throw new Error(data.message || 'Erro ao excluir projeto');
                            }
                        })
                        .catch(error => {
                            console.error('Erro:', error);
                            alert(`Erro ao excluir projeto: ${error.message}`);
                        });
                }
            }







        </script>



    </body>
    <?php
}
?>

</html>