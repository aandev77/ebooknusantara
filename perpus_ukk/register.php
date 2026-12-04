<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Registrasi</title>

    <!-- Font & Template CSS -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .loader_bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 1); /* Warna putih */
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .loader img {
            width: 150px;
            height: 150px;
        }
        .hidden {
    display: none !important;
}
        .register-container {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
        }

        .logo-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-container {
            flex: 2;
            padding: 40px;
        }

        @media (max-width: 768px) {
            .register-container {
                flex-direction: column;
            }

            .logo-container {
                order: -1; /* Pindah ke atas form di mobile */
                margin-bottom: -20px;
            }

            .form-container {
                padding: 20px;
            }

            .text-center h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body class="bg-gradient-primary">
<div class="loader_bg">
        <div class="loader">
            <img src="../img/loading.gif" alt="Loading...">
        </div>
    </div>
    <div class="container">
        <div class="card o-hidden border-0 shadow-lg my-5 col-lg-10 mx-auto">
            <div class="card-body p-0">
                <div class="register-container">

                    <!-- Logo -->
                    <div class="logo-container">
                        <img src="../img/logo.png" alt="Logo" class="img-fluid" style="max-height: 250px;">
                    </div>

                    <!-- Form Registrasi -->
                    <div class="form-container">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Silahkan Registrasi Akun!</h1>
                        </div>
                        <form action="proses_register.php" method="post" class="user">
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" name="nama_lengkap" placeholder="Full name" required>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control form-control-user" name="email" placeholder="Your Email" required>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" name="username" placeholder="Username" required>
                            </div>
                            <div class="form-group position-relative">
                                <input type="password" class="form-control form-control-user" name="password" id="password" placeholder="Password" required>
                                <span class="position-absolute" style="right: 20px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword('password', 'eye-icon')">
                                    <i id="eye-icon" class="fas fa-eye"></i>
                                </span>
                            </div>
                            <div class="form-group position-relative">
                                <input type="password" class="form-control form-control-user" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                                <span class="position-absolute" style="right: 20px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword('confirm_password', 'eye-icon-confirm')">
                                    <i id="eye-icon-confirm" class="fas fa-eye"></i>
                                </span>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" name="alamat" placeholder="Your Address" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-user btn-block">Register</button>
                        </form>
                        <hr>
                        <div class="text-center">
                            <a class="small" href="index.php">Already have an account? Login!</a>
                        </div>
                    </div>

                </div> <!-- End register-container -->
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }

        document.querySelector("form").addEventListener("submit", function (e) {
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm_password").value;

            if (password.length < 6) {
                alert("Password harus minimal 6 karakter.");
                e.preventDefault();
            } else if (password !== confirmPassword) {
                alert("Password dan konfirmasi tidak cocok.");
                e.preventDefault();
            }
        });
    </script>
    <script>
        // Hapus loader setelah 2 detik
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.querySelector('.loader_bg').classList.add('hidden');
            }, 2000); // 2000ms = 2 detik
        });

    </script>
</body>
</html>
