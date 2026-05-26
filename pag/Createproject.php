<?php
session_start();
require "../bd/connect.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

// Buscar utilizadores para equipa responsavel existentes
$teams = [];
$query = "SELECT User_ID, User_Name FROM utilizadores";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $teams[] = $row;
}

// Buscar prioridades
$priorities = [];
$query = "SELECT ID_Prioridade, Nome_Prioridade FROM prioridade";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $priorities[] = $row;
}


// Buscar estados
$states = [];
$query = "SELECT ID_Estado, Nome_Estado FROM estado";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $states[] = $row;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Novo Projeto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<style>
    /* Garante que os dropdowns apareçam acima de outros elementos */
    .form-select:focus {
        z-index: 1051 !important; /* Acima do rodapé */
    }
    
    .dropdown-menu {
        z-index: 1051 !important; /* Acima do rodapé */
    }
    
    /* Estilo para o rodapé */
    footer {
        position: relative;
        z-index: 1050; /* Valor menor que os dropdowns */
    }
    
    /* Ajuste adicional para o container do formulário */
    .project-card {
        position: relative;
        z-index: 1;
        margin-bottom: 2rem; /* Espaço antes do rodapé */
    }
</style>

<body>
    <div class="container">
        <a href="../index.php" class="btn btn-link mb-3">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>

        <div class="project-card">
            <div class="form-header text-center mb-4">
                <h2 class="text-primary"><i class="fas fa-plus-circle"></i> Criar Novo Projeto</h2>
                <p class="text-muted">Preencha os detalhes abaixo para iniciar um novo projeto</p>
            </div>

            <form id="project-form">
                <!-- Seção Básica -->
                <div class="mb-4">
                    <h5 class="text-primary mb-3"><i class="fas fa-info-circle"></i> Informações Básicas</h5>

                    <div class="mb-3">
                        <label for="project-name" class="form-label">Nome do Projeto*</label>
                        <input type="text" class="form-control" id="project-name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição*</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                </div>

                <!-- Seção Datas -->
                <div class="mb-4">
                    <h5 class="text-primary mb-3"><i class="far fa-calendar-alt"></i> Período do Projeto</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start-date" class="form-label">Data de Início*</label>
                            <input type="date" class="form-control" id="start-date" name="start_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end-date" class="form-label">Data de Término*</label>
                            <input type="date" class="form-control" id="end-date" name="end_date" required>
                        </div>
                    </div>
                </div>

                <!-- Seção Configurações -->
                <div class="mb-4">
                    <h5 class="text-primary mb-3"><i class="fas fa-cog"></i> Configurações</h5>

                    <div class="mb-3">
                        <label class="form-label">Responsável pelo Projeto</label>
                        <input type="text" class="form-control"
                            value="<?= htmlspecialchars($_SESSION['user']['User_Name']) ?>" readonly>
                        <small class="text-muted">Você está criando este projeto e será automaticamente o
                            responsável</small>
                    </div>

                    <div class="mb-3">
                        <label for="priority" class="form-label">Prioridade*</label>
                        <select class="form-select" id="priority" name="priority_id" required>
                            <option value="" selected disabled>Selecione a prioridade</option>
                            <?php foreach ($priorities as $priority): ?>
                                <option value="<?= $priority['ID_Prioridade'] ?>">
                                    <?= htmlspecialchars($priority['Nome_Prioridade']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="state" class="form-label">Estado*</label>
                        <select class="form-select" id="state" name="state_id" required>
                            <option value="" selected disabled>Selecione o estado</option>
                            <?php foreach ($states as $state): ?>
                                <option value="<?= $state['ID_Estado'] ?>">
                                    <?= htmlspecialchars($state['Nome_Estado']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-3">
                    <i class="fas fa-plus-circle me-2"></i> Criar Projeto
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('project-form');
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
            document.getElementById('project-form').addEventListener('submit', async function (e) {
                e.preventDefault();

                // Validação básica
                if (!document.getElementById('project-name').value.trim()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Campo obrigatório',
                        text: 'Por favor, preencha o nome do projeto'
                    });
                    return;
                }

                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Criando...';
                submitBtn.disabled = true;

                try {
                    const formData = {
                        name: document.getElementById('project-name').value.trim(),
                        description: document.getElementById('description').value.trim(),
                        start_date: document.getElementById('start-date').value,
                        end_date: document.getElementById('end-date').value,
                        priority_id: document.getElementById('priority').value,
                        state_id: document.getElementById('state').value, // LINHA NOVA ADICIONADA
                        team_id: Array.from(document.getElementById('team').selectedOptions)
                            .map(option => option.value)
                    };

                    const response = await fetch('php/CreateProjectHandler.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Erro ao criar projeto');
                    }

                    await Swal.fire({
                        icon: 'success',
                        title: 'Sucesso!',
                        text: data.message,
                        confirmButtonText: 'OK'
                    });

                    window.location.href = '../index.php';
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