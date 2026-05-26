<?php
session_start(); // Adicione esta linha no topo do arquivo
?>

<div class="settings-container mt-4">
    <div class="settings-card">
        <h3 class="text-center mb-4">Configurações</h3>
        <form id="settings-form" method="POST" action="update_settings.php">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="firstname" class="form-label">Nome utilizador</label>
                        <input type="text" id="firstname" name="username" class="form-control" 
                               value="<?php echo htmlspecialchars($_SESSION['user']['User_Name'] ?? $_SESSION['user_name'] ?? ''); ?>" 
                               placeholder="João">
                    </div>
                    <div class="mb-3">
                        <label for="inputEmail" class="form-label">Email</label>
                        <input type="email" id="inputEmail" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($_SESSION['user']['Email'] ?? $_SESSION['user_email'] ?? ''); ?>" 
                               placeholder="joao@email.com">
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Restante do formulário permanece igual -->
                    <div class="mb-3">
                        <label for="inputPasswordOld" class="form-label">Senha Antiga</label>
                        <input type="password" id="inputPasswordOld" name="old_password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="inputPasswordNew" class="form-label">Nova Senha</label>
                        <input type="password" id="inputPasswordNew" name="new_password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="inputPasswordConfirm" class="form-label">Confirmar Nova Senha</label>
                        <input type="password" id="inputPasswordConfirm" name="confirm_password" class="form-control">
                    </div>
                    <div class="password-requirements mb-3">
                        <p><strong>Requisitos de senha:</strong></p>
                        <ul>
                            <li>Mínimo 8 caracteres</li>
                            <li>Pelo menos um caractere especial</li>
                            <li>Pelo menos um número</li>
                            <li>Pelo menos uma letra maiúscula</li>
                            <li>Não pode ser igual à senha antiga</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                <button type="button" class="btn btn-secondary" onclick="loadInfoBox()">Voltar</button>
            </div>
        </form>
    </div>
</div>

<script>
// Mantenha o script de validação se necessário
document.getElementById('settings-form').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('inputPasswordNew').value;
    const confirmPassword = document.getElementById('inputPasswordConfirm').value;
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Erro',
            text: 'As senhas não coincidem!'
        });
        return;
    }
});
</script>