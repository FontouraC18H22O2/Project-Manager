<?php

require "./bd/connect.php";

if (isset($_POST['email']) && isset($_POST['password'])) {
  $email = $conn->real_escape_string($_POST['email']);
  $password = sha1($_POST['password']); // Usando SHA1 para consistência

  $sql = "SELECT * FROM utilizadores WHERE Email = '$email' AND Senha = '$password'";
  $result = $conn->query($sql);

  if ($result->num_rows == 1) {
    $_SESSION['user'] = $result->fetch_assoc();

    // Redirecionar admins para backoffice
    if ($_SESSION['user']['Tipo_User'] == 4) {
      header("Location: /hd12ºl/PM/backoffice.php");
    } else {
      header("Location: /hd12ºl/PM/index.php");
    }
    exit();
  } else {
    echo "<script>
            Swal.fire({
                title: 'Erro!',
                text: 'Email ou password incorretos',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
  }
}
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
  <style>
    .gradient-custom {
      background: linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1));
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      width: 100%;
      max-width: 500px;
      padding: 40px;
      border-radius: 1rem;
    }

    h1,
    h2 {
      font-size: 2rem;
    }

    .btn {
      padding: 12px;
      font-size: 1.2rem;
    }

    .form-outline input {
      font-size: 1.1rem;
      padding: 12px;
    }
  </style>

</head>
</body>
<section class="gradient-custom">
  <div class="card bg-dark text-white text-center">
    <div class="card-body">
      <h1 class="fw-bold text-uppercase">Bem Vindo ao Project Manager</h1>
      <h2 class="fw-bold text-uppercase">Login</h2>
      <p class="text-white-50 mb-4">Introduzir Email e password!</p>


      <form id="login-form" method="POST">
        <div class="form-outline form-white mb-4">
          <input type="text" id="email" name="email" class="form-control form-control-lg" required />
          <label class="form-label" for="email">Email</label>
        </div>

        <div class="form-outline form-white mb-4">
          <input type="password" id="password" name="password" class="form-control form-control-lg" required />
          <label class="form-label" for="password">Password</label>
        </div>

        <p><a href="./pag/Recuperarpassword.php" class="text-white-50 fw-bold" id="forget">Esqueceu a password?</a></p>

        <button class="btn btn-outline-light btn-lg px-5" type="submit">Login</button>

        <p class="mt-4">Não tem conta? <a href="./pag/CreateLogin.php" class="text-white-50 fw-bold"
            id="Create-login">Criar conta</a></p>
      </form>


      <div id="login-message" class="mt-3 text-warning"></div>

    </div>
  </div>
</section>
</body>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.10.2/mdb.min.js"></script>