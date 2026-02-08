<?php
session_start();
include "../config/koneksi.php";

if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u'");
    $user = mysqli_fetch_assoc($q);

    if ($user && password_verify($p, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        }



        .login-card {
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .2);
            color: #fff;
        }

        .login-card h4 {
            font-weight: 600;
        }

        .form-control {
            border-radius: 12px;
            border: none;
            padding: 12px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 2px rgba(255, 255, 255, .4);
        }

        .btn-login {
            border-radius: 12px;
            padding: 12px;
            background: #fff;
            color: #764ba2;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #f1f1f1;
            transform: translateY(-1px);
        }

        .alert {
            border-radius: 10px;
        }

        .brand {
            font-weight: 600;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>

    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="login-card p-4" style="width: 360px;">
            <div class="text-center mb-3">
                <div class="brand">BLOG PRIBADI</div>
                <small>Admin Panel</small>
            </div>

            <?php if (isset($error)) { ?>
                <div class="alert alert-danger text-center">
                    <?= $error; ?>
                </div>
            <?php } ?>

            <form method="post">
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>

                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <button name="login" class="btn btn-login w-100">
                    Login
                </button>
            </form>
        </div>
    </div>

</body>

</html>