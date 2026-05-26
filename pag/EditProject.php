<?php
session_start();
require "../bd/connect.php";

// Verificar se o ID do projeto foi passado
if (!isset($_GET['project_id']) || !is_numeric($_GET['project_id'])) {
    die("ID do projeto inválido");
}

$project_id = intval($_GET['project_id']);

// Primeiro, verifique se a conexão está OK
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Consulta corrigida para obter os dados do projeto
$sql = "SELECT 
            p.Projeto_ID,
            p.Projeto_Name AS name,
            p.Descrição AS description,
            p.Data_Início AS start_date,
            p.Data_Fim AS end_date,
            pr.ID_Prioridade AS priority_id,
            pr.Nome_Prioridade AS priority_name,
            pr.Cor_Prioridade AS priority_color,
            GROUP_CONCAT(DISTINCT e.nome_equipa SEPARATOR ', ') AS teams
        FROM projeto p
        LEFT JOIN prioridade_projeto pp ON p.Projeto_ID = pp.Projeto_ID
        LEFT JOIN prioridade pr ON pp.ID_Prioridade = pr.ID_Prioridade
        LEFT JOIN equipa_projeto ep ON p.Projeto_ID = ep.Projeto_ID
        LEFT JOIN equipa e ON ep.equipa = e.equipa_id
        WHERE p.Projeto_ID = ?
        GROUP BY p.Projeto_ID";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $project_id);
if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Projeto não encontrado");
}

$project = $result->fetch_assoc();

// Buscar todas as prioridades disponíveis
$priorities = $conn->query("SELECT * FROM prioridade");
if (!$priorities) {
    die("Error fetching priorities: " . $conn->error);
}

// Buscar todas as equipas disponíveis
$teams = $conn->query("SELECT * FROM equipa");
if (!$teams) {
    die("Error fetching teams: " . $conn->error);
}

?>
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Editar Projeto</h4>
        </div>
        <div class="card-body">
            <form id="edit-project-form" data-project-id="<?php echo $project_id; ?>">
                            
           <div class="mb-3">
    <label for="project-name" class="form-label">Nome do Projeto</label>
    <input type="text" class="form-control" id="project-name" name="project-name" 
           value="<?php echo isset($project['name']) ? $project['name'] : ''; ?>" required>
</div>

<div class="mb-3">
    <label for="project-description" class="form-label">Descrição</label>
    <textarea class="form-control" id="project-description" name="project-description" 
              rows="3" required><?php echo isset($project['description']) ? htmlspecialchars($project['description']) : ''; ?></textarea>
</div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="start-date" class="form-label">Data de Início</label>
                        <input type="date" class="form-control" id="start-date" name="start-date" 
                               value="<?php echo $project['start_date'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="end-date" class="form-label">Data de Fim</label>
                        <input type="date" class="form-control" id="end-date" name="end-date" 
                               value="<?php echo $project['end_date'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="priority" class="form-label">Prioridade</label>
                    <select class="form-select" id="priority" name="priority" required>
                        <?php while ($row = $priorities->fetch_assoc()): ?>
                            <option value="<?php echo $row['ID_Prioridade']; ?>" 
                             <?php echo ($row['ID_Prioridade'] === ($project['priority_id'] ?? '')) ? 'selected' : ''; ?>
                                style="color: <?php echo $row['Cor_Prioridade']; ?>">
                                <?php echo $row['Nome_Prioridade']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
             <div class="mb-3">
                    <label for="teams" class="form-label">Equipas</label>
                    <select class="form-select" id="teams" name="teams[]" multiple>
                        <?php 
                        $current_teams = explode(', ', $project['teams'] ?? '');
                        while ($row = $teams->fetch_assoc()): 
                            $is_selected = in_array($row['nome_equipa'], $current_teams);
                        ?>
                            <option value="<?php echo $row['equipa_id']; ?>"
                                <?php echo $is_selected ? 'selected' : ''; ?>>
                                <?php echo $row['nome_equipa']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <small class="text-muted">Mantenha pressionado Ctrl para selecionar múltiplas equipas</small>
                </div>
                
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-secondary me-2" onclick="loadProjectDetails(<?php echo $project_id; ?>)">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Guardar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('edit-project-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = e.target;
    const projectId = form.getAttribute('data-project-id');
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> A guardar...';
    submitBtn.disabled = true;
    
    // Coletar dados do formulário
    const formData = {
        project_id: projectId,
        name: document.getElementById('project-name').value,
        description: document.getElementById('project-description').value,
        start_date: document.getElementById('start-date').value,
        end_date: document.getElementById('end-date').value,
        priority_id: document.getElementById('priority').value,
        teams: Array.from(document.getElementById('teams').selectedOptions).map(option => option.value)
    };
    
    // Validar datas
    if (formData.end_date && formData.start_date > formData.end_date) {
        Swal.fire({
            icon: 'error',
            title: 'Erro',
            text: 'A data de início não pode ser posterior à data de fim'
        });
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        return;
    }
    
    // Enviar para o servidor
    fetch('../php/UpdateProjectHandler.php', {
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
                text: 'Projeto atualizado com sucesso!',
                confirmButtonText: 'OK'
            }).then(() => {
                loadProjects(); // Atualiza a lista na sidebar
                loadProjectDetails(projectId); // Recarrega os detalhes do projeto
            });
        } else {
            throw new Error(data.message || 'Erro ao atualizar projeto');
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
</script>