<?php
session_start();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Informatix Academy</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
            height: 100vh;
            overflow: hidden; 
        }

        .brand-font { font-family: 'Outfit', sans-serif; }

        .login-sidebar {
            background: linear-gradient(rgba(11, 15, 25, 0.7), rgba(67, 97, 238, 0.8)), 
                        url('https://images.unsplash.com/photo-1510915228340-29c85a43dcfe?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            color: white;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 50px;
        }

        .quote-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            border-left: 4px solid #4cc9f0;
        }

        .login-section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 40px;
        }

        .form-floating > .form-control {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            height: 55px;
        }
        .form-floating > .form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }
        .form-floating > label {
            padding-top: 15px;
            padding-left: 15px;
        }

        .btn-login {
            background: #4361ee;
            color: white;
            height: 55px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: #3f37c9;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
        }

        .back-link {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 100;
        }
    </style>
</head>
<body>

    <div class="container-fluid g-0">
        <div class="row g-0">
            
            <div class="col-lg-6 d-none d-lg-block">
                <div class="login-sidebar">
                    <div>
                        <h3 class="brand-font fw-bold"><i class="fas fa-code-branch me-2"></i>Informatix.</h3>
                    </div>
                    
                    <div class="quote-box">
                        <p class="lead mb-2 fst-italic">"Talk is cheap. Show me the code."</p>
                        <small class="text-white-50 fw-bold">- Linus Torvalds (Creator of Linux)</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                
                <a href="index.php" class="btn btn-outline-dark rounded-pill back-link btn-sm fw-bold">
                    <i class="fas fa-arrow-left me-2"></i> Home
                </a>

                <div class="login-section">
                    <div class="login-container">
                        
                        <div class="text-center mb-5">
                            <h2 class="brand-font fw-bold text-dark display-6">Welcome Back!</h2>
                            <p class="text-muted">Masukkan akun mahasiswa/dosen kamu.</p>
                        </div>

                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <div>Login Gagal! Cek email & password.</div>
                            </div>
                        <?php endif; ?>

                        <form action="auth_process.php" method="POST">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                                <label for="email" class="text-muted"><i class="fas fa-envelope me-2"></i>Email Address</label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                <label for="password" class="text-muted"><i class="fas fa-lock me-2"></i>Password</label>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember">
                                    <label class="form-check-label small text-muted" for="remember">Remember me</label>
                                </div>
                                <a href="#" class="small text-primary text-decoration-none fw-bold">Lupa Password?</a>
                            </div>

                            <button type="submit" name="login" class="btn btn-login w-100 mb-4">
                                Masuk Sekarang <i class="fas fa-sign-in-alt ms-2"></i>
                            </button>

                            <div class="text-center">
                                <span class="text-muted small">Belum punya akun?</span>
                                <a href="register.php" class="fw-bold text-primary text-decoration-none small">Daftar disini</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>