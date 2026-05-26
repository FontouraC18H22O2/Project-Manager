<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/logoicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Criar Login</title>
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.10.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 5px;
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
                                <h2 class="text-uppercase text-center mb-5">Criar conta</h2>

                                <form id="register-form" action="CreateLogincrud.php" method="POST">

                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="text" id="username" name="username"
                                            class="form-control form-control-lg" required />
                                        <label class="form-label" for="username">Nome de Utilizador</label>
                                        <div id="username-error" class="error-message"></div>
                                    </div>

                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="email" id="email" name="email" class="form-control form-control-lg"
                                            required />
                                        <label class="form-label" for="email">Email</label>
                                        <div id="email-error" class="error-message"></div>
                                    </div>

                                    <div data-mdb-input-init class="form-outline mb-4 password-container">
                                        <input type="password" id="password" name="password"
                                            class="form-control form-control-lg" required />
                                        <label class="form-label" for="password">Password</label>
                                        <i class="toggle-password fas fa-eye"
                                            onclick="togglePasswordVisibility('password')"></i>
                                        <div id="password-error" class="error-message"></div>
                                    </div>

                                    <div data-mdb-input-init class="form-outline mb-4 password-container">
                                        <input type="password" id="confirm_password" name="confirm_password"
                                            class="form-control form-control-lg" required />
                                        <label class="form-label" for="confirm_password">Confirmar a password</label>
                                        <i class="toggle-password fas fa-eye"
                                            onclick="togglePasswordVisibility('confirm_password')"></i>
                                        <div id="confirm-password-error" class="error-message"></div>
                                    </div>

                                    <div class="d-flex justify-content-center">
                                        <button type="submit" data-mdb-button-init data-mdb-ripple-init
                                            class="btn btn-success btn-block btn-lg gradient-custom-4 text-body">Registar</button>
                                    </div>

                                    <p class="text-center text-muted mt-5 mb-0">Já tem uma conta? <a href="../index.php"
                                            class="fw-bold text-body" id="back-login"><u>Faça login aqui!</u></a></p>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MDBootstrap JavaScript -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.10.2/mdb.min.js"></script>

    <script>
        // Função para mostrar/esconder password
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling;

            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        document.getElementById('register-form').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('../php/CreateLogincrud.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Mostrar pop-up de sucesso e redirecionar
                        Swal.fire({
                            title: 'Sucesso!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = data.redirect;
                        });
                    } else {
                        // Mostrar erros
                        Swal.fire({
                            title: 'Erro!',
                            html: data.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Erro!',
                        text: 'Ocorreu um erro ao processar o registo.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
        });
    </script>
</body>

</html>