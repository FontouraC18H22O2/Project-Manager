<?php
session_start();
require "../bd/connect.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

// Obter o ID do projeto da URL
$projectId = isset($_GET['project_id']) ? intval($_GET['project_id']) : 0;

// Buscar utilizadores disponíveis
$users = [];
$query = "SELECT User_ID, User_Name FROM utilizadores";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Nova Tarefa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fb;
        }

        .task-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            margin: 2rem auto;
            max-width: 800px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h2 {
            color: #4361ee;
            font-weight: 700;
        }

        .back-btn {
            color: #4361ee;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .date-inputs {
            display: flex;
            gap: 1rem;
        }

        .date-inputs .form-group {
            flex: 1;
        }

        @media (max-width: 768px) {
            .task-card {
                padding: 1.5rem;
                margin: 1rem;
            }

            .date-inputs {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="javascript:history.back()" class="back-btn">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>

        <div class="task-card">
            <div class="form-header">
                <h2><i class="fas fa-tasks"></i> Criar Nova Tarefa</h2>
                <p>Preencha os detalhes abaixo para criar uma nova tarefa</p>
            </div>

            <form id="task-form">
                <input type="hidden" id="project-id" value="<?= $projectId ?>">

                <!-- Seção Básica -->
                <div class="mb-4">
                    <h5 class="mb-3"><i class="fas fa-info-circle"></i> Informações Básicas</h5>

                    <div class="form-group mb-3">
                        <label for="task-name" class="form-label">Nome da Tarefa*</label>
                        <input type="text" class="form-control" id="task-name" required>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Descrição*</label>
                        <textarea class="form-control" id="description" rows="3" required></textarea>
                    </div>
                </div>

                <!-- Seção de responsaveis -->
                <div class="mb-4">
                    <h5 class="mb-3"><i class="fas fa-users"></i> Atribuição</h5>

                    <div class="form-group">
                        <label for="task-responsible" class="form-label">Responsável pela Tarefa*</label>
                        <select class="form-select" id="task-responsible" required>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user['User_ID'] ?>" <?= $user['User_ID'] == $_SESSION['user']['User_ID'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($user['User_Name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Seção Datas -->
                <div class="mb-4">
                    <h5 class="mb-3"><i class="far fa-calendar-alt"></i> Período da Tarefa</h5>

                    <div class="date-inputs">
                        <div class="form-group">
                            <label for="start-date" class="form-label">Data de Início*</label>
                            <input type="date" class="form-control" id="start-date" required>
                        </div>

                        <div class="form-group">
                            <label for="end-date" class="form-label">Data de Conclusão*</label>
                            <input type="date" class="form-control" id="end-date" required>
                        </div>
                    </div>
                </div>

                <!-- Seção Estado -->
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

                <button type="submit" class="btn btn-primary w-100 mt-3">
                    <i class="fas fa-plus-circle me-2"></i> Criar Tarefa
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('task-form');
            const startDate = document.getElementById('start-date');
            const endDate = document.getElementById('end-date');

            // Validação de datas
            startDate.addEventListener('change', function () {
                if (endDate.value && new Date(startDate.value) > new Date(endDate.value)) {
                    endDate.value = '';
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data inválida',
                        text: 'A data de término não pode ser anterior à data de início',
                    });
                }
            });

            endDate.addEventListener('change', function () {
                if (startDate.value && new Date(endDate.value) < new Date(startDate.value)) {
                    endDate.value = '';
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data inválida',
                        text: 'A data de término não pode ser anterior à data de início',
                    });
                }
            });

            // Envio do formulário
            form.addEventListener('submit', async function (e) {
                e.preventDefault();

                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Criando...';
                submitBtn.disabled = true;

                try {
                    // Coletar dados
                    const formData = {
                        project_id: document.getElementById('project-id').value,
                        name: document.getElementById('task-name').value.trim(),
                        description: document.getElementById('description').value.trim(),
                        start_date: startDate.value,
                        end_date: endDate.value,
                        responsible_id: document.getElementById('task-responsible').value,
                        status_id: document.getElementById('task-status').value
                    };

                    // Enviar para o servidor
                    const response = await fetch('../php/CreateTaskHandler.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Erro ao criar tarefa');
                    }

                    // Sucesso
                    await Swal.fire({
                        icon: 'success',
                        title: 'Tarefa criada!',
                        text: 'Sua tarefa foi criada com sucesso.',
                        showConfirmButton: true,
                        confirmButtonText: 'OK'
                    });

                    // Redirecionar para os detalhes da tarefa
                    window.location.href = `../php/Task-Details.php?task_id=${data.task_id}`;

                } catch (error) {
                    console.error('Erro:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: error.message,
                    });
                } finally {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            });
        });
    </script>
</body>

</html>