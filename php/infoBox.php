<?php
session_start();
require "../bd/connect.php";

if (!isset($_SESSION['user'])) {
    die("Acesso não autorizado");
}

$userId = $_SESSION['user']['User_ID'];

// Função para criar uma versão clara da cor para o fundo
function getLightColorVariant($hexColor)
{
    // Converte HEX para RGB
    list($r, $g, $b) = sscanf($hexColor, "#%02x%02x%02x");

    // Ajusta os componentes RGB para versão mais clara
    $r = min(255, $r + 50);
    $g = min(255, $g + 50);
    $b = min(255, $b + 50);

    // Converte de volta para HEX
    return sprintf("#%02x%02x%02x", $r, $g, $b);
}

// Consulta para obter os projetos mais recentes do usuário que não estão eliminados
$query = "
    SELECT p.Projeto_ID, p.Projeto_Name, p.Descrição, p.Data_Início, p.Data_Fim, 
           pr.Nome_Prioridade, pr.Cor_Prioridade,
           GROUP_CONCAT(DISTINCT u.User_Name SEPARATOR ', ') AS team_members
    FROM projeto p
    LEFT JOIN equipa_projeto ep ON p.Projeto_ID = ep.Projeto_ID
    LEFT JOIN prioridade_projeto pp ON p.Projeto_ID = pp.Projeto_ID
    LEFT JOIN prioridade pr ON pp.ID_Prioridade = pr.ID_Prioridade
    LEFT JOIN utilizadores u ON ep.User_ID = u.User_ID
    LEFT JOIN estado_projeto ep2 ON p.Projeto_ID = ep2.Projeto_ID
    LEFT JOIN estado e ON ep2.ID_Estado = e.ID_Estado
    WHERE (p.User_Responsável = ? OR ep.User_ID = ?)
    AND (e.Nome_Estado IS NULL OR e.Nome_Estado != 'Eliminado')
    GROUP BY p.Projeto_ID
    ORDER BY p.Data_Início DESC
    LIMIT 5
";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Erro na preparação da query: " . $conn->error);
}

$stmt->bind_param("ii", $userId, $userId);
$stmt->execute();
$result = $stmt->get_result();
$projects = $result->fetch_all(MYSQLI_ASSOC);
?>

<style>
    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .dashboard-header {
        margin-bottom: 30px;
    }

    .dashboard-title {
        font-size: 28px;
        color: #343a40;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .dashboard-subtitle {
        color: #6c757d;
        font-size: 16px;
    }

    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .project-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        padding: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .project-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
    }

    .project-name {
        font-size: 18px;
        font-weight: 600;
        color: #212529;
        margin-bottom: 10px;
    }

    .project-description {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    .project-meta {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 10px;
    }

    .project-priority {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .project-team {
        font-size: 13px;
        color: #6c757d;
        margin-top: 5px;
    }

    .project-dates {
        font-size: 13px;
        color: #6c757d;
        margin-top: 10px;
    }

    .project-actions {
        margin-top: 15px;
        display: flex;
        gap: 10px;
    }

    .btn-view {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-view:hover {
        background-color: #0069d9;
    }

    .no-projects {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px;
        color: #6c757d;
    }
</style>

<div class="projects-grid">
    <?php if (count($projects) > 0): ?>
        <?php foreach ($projects as $project): ?>
            <div class="project-card">
                <h3 class="project-name"><?= htmlspecialchars($project['Projeto_Name']) ?></h3>
                <p class="project-description"><?= htmlspecialchars($project['Descrição']) ?></p>

                <div class="project-meta">
                    <?php
                    $priorityName = htmlspecialchars($project['Nome_Prioridade']);
                    $priorityStyle = '';
                    
                    if (!empty($project['Cor_Prioridade'])) {
                        $priorityStyle = sprintf(
                            "background-color: %s; color: %s;",
                            $project['Cor_Prioridade'], // Original color as background
                            '#ffffff' // White text for contrast
                        );
                    } else {
                        $priorityStyle = "background-color: #f8f9fa; color: #6c757d;";
                    }
                    ?>
                    <span class="project-priority" style="<?= $priorityStyle ?>">
                        <?= $priorityName ?>
                    </span>
                    <?php if (!empty($project['team_members'])): ?>
                        <span class="project-team">Equipa: <?= htmlspecialchars($project['team_members']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="project-dates">
                    <span>Início: <?= date('d/m/Y', strtotime($project['Data_Início'])) ?></span> -
                    <span>Término: <?= date('d/m/Y', strtotime($project['Data_Fim'])) ?></span>
                </div>

                <div class="project-actions">
                    <button class="btn-view" onclick="loadProjectDetails(<?= $project['Projeto_ID'] ?>)">
                        Ver Detalhes
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-projects">
            <p>Você ainda não está associado a nenhum projeto.</p>
        </div>
    <?php endif; ?>
</div>

<script>
    document.getElementById('create-project')?.addEventListener('click', function () {
        document.getElementById('create-project').click();
    });
</script>   