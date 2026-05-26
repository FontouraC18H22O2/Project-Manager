<?php
session_start();
require "./bd/connect.php";

// Verificar se é admin
if ($_SESSION['user']['Tipo_User'] != 4) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backoffice Admin</title>
    <!-- Incluir os mesmos estilos do index.php -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Estilos similares ao index.php */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f2f5;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #343a40, #212529);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
        }

        .content {
            margin-left: 300px;
            padding: 20px;
        }

        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .table-container {
            position: relative;
        }

        .table-container .btn-group {
            position: absolute;
            top: 10px;
            right: 20px;
        }
        .btn-sm {
            margin-right: 5px;
        }

        .btn-sm i {
            margin-right: 3px;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2><img src="img/logo.png" alt="Logo" width="40"> Admin Panel</h2>
        <div class="d-flex justify-content-between align-items-center">
            <h4><?php echo htmlspecialchars($_SESSION['user']['User_Name']); ?></h4>
        </div>
        <hr>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white" href="#" id="users-tab">Utilizadores</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="#" id="priorities-tab">Prioridades</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="#" id="states-tab">Estados</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="#" id="usertypes-tab">Tipos de Utilizador</a>
            </li>
            <hr>
            <li class="nav-item">
                <a href="./pag/logout.php" class="btn btn-danger">Logout</a>
            </li>
        </ul>
    </div>

    <div class="content">
        <div id="users-section" class="table-container">
            <h3>Gestão de Utilizadores</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="users-table">
                    <!-- Dados serão carregados via AJAX -->
                </tbody>
            </table>
        </div>

        <div id="priorities-section" class="table-container" style="display:none;">
            <h3>Gestão de Prioridades</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Cor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="priorities-table">
                    <!-- Dados serão carregados via AJAX -->
                </tbody>
            </table>
            <div class="mb-3">
                <button class="btn btn-success" id="add-priority">Adicionar</button>
            </div>
        </div>

        <div id="states-section" class="table-container" style="display:none;">
            <h3>Gestão de Estados</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="states-table">
                    <!-- Dados serão carregados via AJAX -->
                </tbody>
            </table>
            <div class="mb-3">
                <button class="btn btn-success" id="add-state">Adicionar</button>
            </div>
        </div>

        <div id="usertypes-section" class="table-container" style="display:none;">
            <h3>Gestão de Tipos de Utilizador</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="usertypes-table">
                    <!-- Dados serão carregados via AJAX -->
                </tbody>
            </table>
            <div class="mb-3">
                <button class="btn btn-success" id="add-usertype">Adicionar</button>
            </div>
        </div>
    </div>

    <!-- Modal para edição -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal-body-content">
                    <!-- Conteúdo será carregado dinamicamente -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            // Carregar utilizadores por padrão
            loadUsers();

            // Navegação entre abas
            $('#users-tab').click(function () {
                $('.table-container').hide();
                $('#users-section').show();
                loadUsers();
            });

            $('#priorities-tab').click(function () {
                $('.table-container').hide();
                $('#priorities-section').show();
                loadPriorities();
            });

            $('#states-tab').click(function () {
                $('.table-container').hide();
                $('#states-section').show();
                loadStates();
            });

            $('#usertypes-tab').click(function () {
                $('.table-container').hide();
                $('#usertypes-section').show();
                loadUserTypes();
            });

            // Funções para carregar dados
            function loadUsers() {
                $.get('php/admin/get_users.php', function (data) {
                    $('#users-table').html(data);
                });
            }

            function loadPriorities() {
                $.get('php/admin/get_priorities.php', function (data) {
                    $('#priorities-table').html(data);
                });
            }

            function loadStates() {
                $.get('php/admin/get_states.php', function (data) {
                    $('#states-table').html(data);
                });
            }

            function loadUserTypes() {
                $.get('php/admin/get_usertypes.php', function (data) {
                    $('#usertypes-table').html(data);
                });
            }

            // Delegar eventos para botões dinâmicos
            $(document).on('click', '.edit-btn', function () {
                const type = $(this).data('type');
                const id = $(this).data('id');
                const title = type === 'usertype' ? 'Tipo de Utilizador' :
                    type === 'priority' ? 'Prioridade' :
                        type === 'state' ? 'Estado' : 'Utilizador';

                $('#editModal .modal-title').text(`Editar ${title}`);

                $.get(`php/admin/get_edit_form.php?type=${type}&id=${id}`, function (data) {
                    $('#modal-body-content').html(data);
                    $('#editModal').modal('show');
                });
            });

            $(document).on('submit', '#edit-form', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.post('php/admin/update_item.php', formData, function (response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        // Recarregar a seção apropriada
                        if (response.type === 'user') loadUsers();
                        if (response.type === 'priority') loadPriorities();
                        if (response.type === 'state') loadStates();
                        if (response.type === 'usertype') loadUserTypes();
                    }
                }, 'json');
            });

            // Adicionar novo item
            $('#add-usertype, #add-priority, #add-state').click(function () {
                const type = this.id.split('-')[1];
                const title = type === 'usertype' ? 'Tipo de Utilizador' :
                    type === 'priority' ? 'Prioridade' : 'Estado';

                $('#modal-body-content').html(`
                    <form id="create-form">
                        <input type="hidden" name="type" value="${type}">
                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        ${type === 'priority' ? `
                        <div class="mb-3">
                            <label class="form-label">Cor</label>
                            <input type="color" name="color" class="form-control form-control-color" value="#ff0000" required>
                        </div>` : ''}
                        <button type="submit" class="btn btn-primary">Criar</button>
                    </form>
                `);

                $('#editModal .modal-title').text(`Novo ${title}`);
                $('#editModal').modal('show');
            });

            // Eliminar item individual
            $(document).on('click', '.delete-single-btn', function () {
                const type = $(this).data('type');
                const id = $(this).data('id');

                if (confirm('Tem certeza que deseja eliminar este item?')) {
                    $.post('php/admin/delete_item.php', {
                        type: type,
                        ids: JSON.stringify([id]) // Enviar como array com um único elemento
                    }, function (response) {
                        if (response.success) {
                            alert('Item eliminado com sucesso');
                            // Recarregar a seção apropriada
                            if (type === 'usertype') loadUserTypes();
                            if (type === 'priority') loadPriorities();
                            if (type === 'state') loadStates();
                        } else {
                            alert('Erro: ' + (response.error || 'Ocorreu um erro'));
                        }
                    }, 'json').fail(function (jqXHR, textStatus, errorThrown) {
                        alert('Erro na requisição: ' + textStatus);
                        console.error(errorThrown);
                    });
                }
            });

            // Criar novo item
            $(document).on('submit', '#create-form', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.post('php/admin/create_item.php', formData, function (response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        // Recarregar a seção apropriada
                        const type = formData.match(/type=([^&]+)/)[1];
                        if (type === 'usertype') loadUserTypes();
                        if (type === 'priority') loadPriorities();
                        if (type === 'state') loadStates();
                    } else {
                        alert('Erro: ' + (response.error || 'Ocorreu um erro'));
                    }
                }, 'json');
            });
        });
    </script>
</body>

</html>