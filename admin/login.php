<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="../assets/font-awesome/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style-login.css">

    <title>MyBlog - Login Administrator</title>
</head>

<body>
    <?php
    // $password = '12345';
    // echo password_hash($password, PASSWORD_DEFAULT);
?>

    <div class="login-wrapper">

        <div class="login-container">

            <div class="login-card">

                <!-- Login Header -->
                <div class="text-center">

                    <div class="login-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div class="logo">
                        My<span>Blog.</span>
                    </div>

                    <h1 class="login-title">
                        Login Administrator
                    </h1>

                    <p class="login-description">
                        Silakan masuk untuk mengelola website Anda.
                    </p>

                </div>

                <!-- Form Login -->
                <form action="proses-login.php" method="post">

                    <!-- Email -->
                    <div class="form-group">

                        <label for="email">Email</label>

                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-envelope"></i>
                                </span>
                            </div>

                            <input type="email" name="email" id="email" class="form-control"
                                placeholder="Masukkan email" autocomplete="username" required autofocus>

                        </div>

                    </div>

                    <!-- Password -->
                    <div class="form-group">

                        <label for="password">Password</label>

                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>

                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Masukkan password" autocomplete="current-password" required>

                        </div>

                    </div>

                    <!-- Tombol Login -->
                    <button type="submit" name="login" class="btn btn-login btn-block">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Masuk
                    </button>

                    <!-- Reset Form -->
                    <button type="reset" name="batal" class="btn btn-reset btn-block mt-2">
                        <i class="fas fa-undo mr-1"></i>
                        Reset Form
                    </button>

                </form>

                <!-- Kembali ke Beranda -->
                <div class="back-home">

                    <a href="../index.php">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali ke Beranda
                    </a>

                </div>

            </div>

            <!-- Copyright -->
            <div class="copyright">
                &copy; <?= date('Y'); ?> MyBlog.
                All Rights Reserved.
            </div>

        </div>

    </div>

    <script src="../assets/js/jquery-3.4.1.slim.min.js"></script>
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>

</body>

</html>