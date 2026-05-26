
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../src/Exception.php';
require '../src/SMTP.php';
require '../src/PhpMailer.php';

function configureMailer()
{
    $mail = new PHPMailer(true);

    try {
        // Configurações do servidor SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Seu servidor SMTP
        $mail->SMTPAuth = true;
        $mail->Username = 'hugo.fontouradias@gmail.com'; // Seu email
        $mail->Password = 'ifohztdwaqlfsvzp'; // Sua senha
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];
        // Remetente
        $mail->setFrom('hugo.fontouradias@gmail.com', 'Project Manager');
        $mail->addReplyTo('hugo.fontouradias@gmail.com', 'Project Manager');

        return $mail;
    } catch (Exception $e) {
        error_log("Erro ao configurar PHPMailer: " . $e->getMessage());
        return null;
    }
}

function sendTeamNotificationEmail($userEmail, $userName, $projectName, $managerName)
{
    // Validação básica dos parâmetros
    if (empty($userEmail) || empty($userName) || empty($projectName) || empty($managerName)) {
        error_log("Parâmetros inválidos para sendTeamNotificationEmail");
        return false;
    }

    // Configuração do PHPMailer
    $mail = configureMailer();
    if (!$mail) {
        error_log("Falha ao configurar o PHPMailer - função configureMailer retornou nulo");
        return false;
    }

    try {
        // Configurações adicionais de debug
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Habilita saída de debug detalhada
        $mail->Debugoutput = function ($str, $level) {
            error_log("SMTP debug level $level: $str");
        };

        // Destinatário
        if (!$mail->addAddress($userEmail, $userName)) {
            error_log("Endereço de email inválido: $userEmail");
            return false;
        }

        // Assunto
        $mail->Subject = 'Foste adicionado ao projeto: ' . $projectName;

        // Corpo do email (HTML)
        $mail->isHTML(true);
        $mail->Body = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { color: #2c3e50; }
                    .footer { margin-top: 20px; font-size: 0.9em; color: #7f8c8d; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <h2 class='header'>Olá $userName,</h2>
                    <p>Foste adicionado a uma equipa do projeto <strong>$projectName</strong> pelo responsável $managerName.</p>
                    <p>Agora podes aceder a todas as informações e tarefas relacionadas a este projeto no sistema Project Manager.</p>
                    <div class='footer'>
                        <p>Atenciosamente,</p>
                        <p>Equipe Project Manager</p>
                        <p>" . date('d/m/Y H:i') . "</p>
                    </div>
                </div>
            </body>
            </html>
        ";

        // Versão texto simples
        $mail->AltBody = "Olá $userName,\n\n"
            . "Foste adicionado ao projeto $projectName por $managerName.\n\n"
            . "Agora podes aceder a todas as informações e tarefas relacionadas a este projeto no sistema Project Manager.\n\n"
            . "Data: " . date('d/m/Y H:i') . "\n\n"
            . "Atenciosamente,\n"
            . "Equipe Project Manager";

        // Envio do email
        if (!$mail->send()) {
            error_log("Falha ao enviar email para $userEmail. Erro: " . $mail->ErrorInfo);
            return false;
        }

        error_log("Email enviado com sucesso para $userEmail");
        return true;

    } catch (Exception $e) {
        error_log("EXCEÇÃO ao enviar email para $userEmail: " . $e->getMessage() .
            "\nPHPMailer Error: " . ($mail->ErrorInfo ?? 'N/A'));
        return false;
    }
}


//função de email de verificação para recuperar password 
function sendVerificationCodeEmail($userEmail, $userName, $verificationCode)
{
    $mail = configureMailer();
    if (!$mail) {
        error_log("Falha ao configurar o PHPMailer");
        return false;
    }

    try {
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Ativar debug
        $mail->Debugoutput = function ($str, $level) {
            error_log("SMTP debug level $level: $str");
        };

        $mail->addAddress($userEmail, $userName);
        $mail->Subject = 'Codigo de verificacão para recuperar password';

        // Corpo do email (HTML)
        $mail->isHTML(true);
        $mail->Body = "
            <h2>Olá $userName,</h2>
            <p>Recebemos uma solicitação para redefinir sua password. Use o código abaixo para verificar sua identidade:</p>
            <h3 style='background: #f4f4f4; padding: 10px; display: inline-block; border-radius: 5px;'>$verificationCode</h3>
            <p>Este código é válido por 15 minutos. Se você não solicitou esta alteração, por favor ignore este email.</p>
            <br>
            <p>Atenciosamente,</p>
            <p>Equipe Project Manager</p>
        ";

        // Versão texto simples
        $mail->AltBody = "Olá $userName,\n\nUse este código para verificar sua identidade: $verificationCode\n\nEste código é válido por 15 minutos.\n\nAtenciosamente,\nEquipe Project Manager";

        $mail->send();

        if (!$mail->send()) {
            error_log("Erro ao enviar email: " . $mail->ErrorInfo);
            return false;
        }

        return true;
    } catch (Exception $e) {
        error_log("Exception ao enviar email: " . $e->getMessage());
        return false;
    }
}


function sendTaskNotificationEmail($userEmail, $userName, $taskName, $projectName, $responsibleName)
{
    // Validação básica dos parâmetros
    if (empty($userEmail) || empty($userName) || empty($taskName) || empty($projectName) || empty($responsibleName)) {
        error_log("Parâmetros inválidos para sendTaskNotificationEmail");
        return false;
    }

    // Configuração do PHPMailer
    $mail = configureMailer();
    if (!$mail) {
        error_log("Falha ao configurar o PHPMailer - função configureMailer retornou nulo");
        return false;
    }

    try {
        // Configurações adicionais de debug
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Habilita saída de debug detalhada
        $mail->Debugoutput = function ($str, $level) {
            error_log("SMTP debug level $level: $str");
        };

        // Destinatário
        if (!$mail->addAddress($userEmail, $userName)) {
            error_log("Endereço de email inválido: $userEmail");
            return false;
        }

        // Assunto
        $mail->Subject = 'Foste adicionado à tarefa: ' . $taskName . ' (Projeto: ' . $projectName . ')';

        // Corpo do email (HTML)
        $mail->isHTML(true);
        $mail->Body = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { color: #2c3e50; }
                    .footer { margin-top: 20px; font-size: 0.9em; color: #7f8c8d; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <h2 class='header'>Olá $userName,</h2>
                    <p>Foste adicionado à tarefa <strong>$taskName</strong> do projeto <strong>$projectName</strong> pelo responsável $responsibleName.</p>
                    <p>Agora podes aceder a todas as informações relacionadas a esta tarefa no sistema Project Manager.</p>
                    <div class='footer'>
                        <p>Atenciosamente,</p>
                        <p>Equipe Project Manager</p>
                    </div>
                </div>
            </body>
            </html>
        ";

        // Versão texto simples
        $mail->AltBody = "Olá $userName,\n\n"
            . "Foste adicionado à tarefa '$taskName' do projeto '$projectName' por $responsibleName.\n\n"
            . "Agora podes aceder a todas as informações relacionadas a esta tarefa no sistema Project Manager.\n\n"
            . "Data: " . date('d/m/Y H:i') . "\n\n"
            . "Atenciosamente,\n"
            . "Equipe Project Manager";

        // Envio do email
        if (!$mail->send()) {
            error_log("Falha ao enviar email para $userEmail. Erro: " . $mail->ErrorInfo);
            return false;
        }

        error_log("Email enviado com sucesso para $userEmail");
        return true;

    } catch (Exception $e) {
        error_log("EXCEÇÃO ao enviar email para $userEmail: " . $e->getMessage() .
            "\nPHPMailer Error: " . ($mail->ErrorInfo ?? 'N/A'));
        return false;
    }
}



?>