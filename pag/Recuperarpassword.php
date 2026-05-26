<?php
session_start();
require_once '../php/mail_config.php';
require_once '../bd/connect.php'; // Usando seu arquivo de conexão existente

// Gerar código de verificação aleatório
function generateVerificationCode() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

// Processar solicitação de código
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // Solicitar código de verificação
    if ($_POST['action'] === 'request_code' && isset($_POST['email'])) {
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        
        try {
            $stmt = $conn->prepare("SELECT User_ID, User_Name FROM utilizadores WHERE Email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                echo json_encode(['success' => false, 'message' => 'Email não encontrado.']);
                exit;
            }
            
            $user = $result->fetch_assoc();
            $verificationCode = generateVerificationCode();
            
            $_SESSION['verification_code'] = $verificationCode;
            $_SESSION['verification_email'] = $email;
            $_SESSION['user'] = $user['User_ID'];
            $_SESSION['code_expiry'] = time() + 900; // 15 minutos
            
            // Enviar email com o código
            $sent = sendVerificationCodeEmail($email, $user['User_Name'], $verificationCode);
            
            if ($sent) {
                echo json_encode(['success' => true, 'message' => 'Código enviado com sucesso!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Falha ao enviar código.']);
            }
        } catch (Exception $e) {
            error_log("Erro na solicitação de código: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Erro no servidor.']);
        }
        exit;
    }
    
    // Verificar código
    if ($_POST['action'] === 'verify_code' && isset($_POST['code'])) {
        if (!isset($_SESSION['verification_code']) || !isset($_SESSION['code_expiry'])) {
            echo json_encode(['success' => false, 'message' => 'Solicitação inválida.']);
            exit;
        }
        
        if (time() > $_SESSION['code_expiry']) {
            echo json_encode(['success' => false, 'message' => 'Código expirado.']);
            exit;
        }
        
        if ($_POST['code'] === $_SESSION['verification_code']) {
            $_SESSION['code_verified'] = true;
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Código inválido.']);
        }
        exit;
    }
    
    // Atualizar senha
    if ($_POST['action'] === 'update_password' && isset($_POST['new_password'])) {
        if (!isset($_SESSION['code_verified']) || !$_SESSION['code_verified']) {
            echo json_encode(['success' => false, 'message' => 'Verificação necessária.']);
            exit;
        }
        
        $newPassword = $_POST['new_password'];
        $hashedPassword = sha1($newPassword); // Usando SHA1 para compatibilidade
        
        try {
            $stmt = $conn->prepare("UPDATE utilizadores SET Senha = ? WHERE User_ID = ?");
            $stmt->bind_param("si", $hashedPassword, $_SESSION['user']);
            
            if ($stmt->execute()) {
                // Limpar a sessão
                session_unset();
                session_destroy();
                
                echo json_encode(['success' => true, 'message' => 'Senha atualizada com sucesso!']);
            } else {
                throw new Exception("Erro ao atualizar senha: " . $stmt->error);
            }
        } catch (Exception $e) {
            error_log("Erro na atualização de senha: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Falha ao atualizar senha.']);
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Password</title>
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.10.2/mdb.min.css" rel="stylesheet">
    <style>
        .gradient-custom-3 {
            background: #84fab0;
            background: -webkit-linear-gradient(to right, rgba(106, 17, 203, 1), rgba(137, 117, 252, 1));
            background: linear-gradient(to right, rgba(106, 17, 203, 1), rgba(137, 117, 252, 1))
        }

        .gradient-custom-4 {
            background: #7c10c5;
            background: -webkit-linear-gradient(to right, rgba(106, 17, 203, 1), rgba(137, 117, 252, 1));
            background: linear-gradient(to right, rgba(106, 17, 203, 1), rgba(137, 117, 252, 1))
        }
        
        .hidden {
            display: none;
        }
        
        #message {
            min-height: 20px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<section class="vh-100 bg-image"
    style="background-image: url('https://mdbcdn.b-cdn.net/img/Photos/new-templates/search-box/img4.webp');">
    <div class="mask d-flex align-items-center h-100 gradient-custom-3">
        <div class="container h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12 col-md-9 col-lg-7 col-xl-6">
                    <div class="card" style="border-radius: 15px;">
                        <div class="card-body p-5">
                            <h2 class="text-uppercase text-center mb-5">Recuperar Password</h2>

                            <form id="recoveryForm">
                                <div id="emailStep">
                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="email" id="email" name="email" class="form-control form-control-lg" required />
                                        <label class="form-label">Email</label>
                                    </div>

                                    <div class="d-flex justify-content-center">
                                        <button type="button" data-mdb-button-init data-mdb-ripple-init
                                            class="btn btn-success btn-block btn-lg gradient-custom-4 text-body"
                                            id="requestCode">Enviar Código</button>
                                    </div>
                                </div>

                                <div id="verificationStep" class="hidden">
                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="text" id="verificationCode" name="code" class="form-control form-control-lg" required />
                                        <label class="form-label">Código de Verificação</label>
                                    </div>

                                    <div class="d-flex justify-content-center">
                                        <button type="button" data-mdb-button-init data-mdb-ripple-init
                                            class="btn btn-success btn-block btn-lg gradient-custom-4 text-body"
                                            id="verifyCode">Verificar Código</button>
                                    </div>
                                </div>

                                <div id="passwordStep" class="hidden">
                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="password" id="newPassword" name="new_password" class="form-control form-control-lg" required minlength="6" />
                                        <label class="form-label">Nova Senha</label>
                                    </div>

                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="password" id="confirmPassword" class="form-control form-control-lg" required minlength="6" />
                                        <label class="form-label">Confirmar Nova Senha</label>
                                    </div>

                                    <div class="d-flex justify-content-center">
                                        <button type="button" data-mdb-button-init data-mdb-ripple-init
                                            class="btn btn-success btn-block btn-lg gradient-custom-4 text-body"
                                            id="updatePassword">Atualizar Senha</button>
                                    </div>
                                </div>

                                <p class="text-center text-muted mt-5 mb-0">Já tem uma conta? <a href="../index.php"
                                        class="fw-bold text-body" id="back-login"><u>Faça login aqui!</u></a></p>
                            </form>

                            <div id="message" class="mt-3 text-center"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</body>
<!-- MDBootstrap JavaScript -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.10.2/mdb.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const emailStep = document.getElementById('emailStep');
        const verificationStep = document.getElementById('verificationStep');
        const passwordStep = document.getElementById('passwordStep');
        const messageDiv = document.getElementById('message');
        
        function showMessage(message, isSuccess) {
            messageDiv.textContent = message;
            messageDiv.style.color = isSuccess ? 'green' : 'red';
        }
        
        // Solicitar código
        document.getElementById('requestCode').addEventListener('click', function() {
            const email = document.getElementById('email').value.trim();
            
            if (!email) {
                showMessage('Por favor, insira seu email.', false);
                return;
            }
            
            fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=request_code&email=${encodeURIComponent(email)}`
            })
            .then(response => {
                if (!response.ok) throw new Error('Erro na rede');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showMessage(data.message, true);
                    emailStep.classList.add('hidden');
                    verificationStep.classList.remove('hidden');
                } else {
                    showMessage(data.message, false);
                }
            })
            .catch(error => {
                showMessage('Erro ao processar solicitação.', false);
                console.error('Error:', error);
            });
        });
        
        // Verificar código
        document.getElementById('verifyCode').addEventListener('click', function() {
            const code = document.getElementById('verificationCode').value.trim();
            
            if (!code) {
                showMessage('Por favor, insira o código.', false);
                return;
            }
            
            fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=verify_code&code=${encodeURIComponent(code)}`
            })
            .then(response => {
                if (!response.ok) throw new Error('Erro na rede');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showMessage('Código verificado com sucesso!', true);
                    verificationStep.classList.add('hidden');
                    passwordStep.classList.remove('hidden');
                } else {
                    showMessage(data.message, false);
                }
            })
            .catch(error => {
                showMessage('Erro ao verificar código.', false);
                console.error('Error:', error);
            });
        });
        
        // Atualizar senha
        document.getElementById('updatePassword').addEventListener('click', function() {
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (!newPassword || !confirmPassword) {
                showMessage('Por favor, preencha ambos os campos de senha.', false);
                return;
            }
            
            if (newPassword.length < 6) {
                showMessage('A senha deve ter pelo menos 6 caracteres.', false);
                return;
            }
            
            if (newPassword !== confirmPassword) {
                showMessage('As senhas não coincidem.', false);
                return;
            }
            
            fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=update_password&new_password=${encodeURIComponent(newPassword)}`
            })
            .then(response => {
                if (!response.ok) throw new Error('Erro na rede');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showMessage(data.message, true);
                    setTimeout(() => {
                        window.location.href = '../index.php';
                    }, 2000);
                } else {
                    showMessage(data.message, false);
                }
            })
            .catch(error => {
                showMessage('Erro ao atualizar senha.', false);
                console.error('Error:', error);
            });
        });
        
        // Voltar para login
        document.getElementById('back-login').addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = "../index.php";
        });
    });
</script>
</html>