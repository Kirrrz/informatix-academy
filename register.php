<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Informatix Academy</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; height: 100vh; overflow: hidden; }
        .brand-font { font-family: 'Outfit', sans-serif; }
        
        .register-sidebar {
            background: linear-gradient(rgba(67, 97, 238, 0.8), rgba(11, 15, 25, 0.8)), 
                        url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 50px;
        }

        .register-section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto; 
        }
        .register-container { width: 100%; max-width: 500px; padding: 40px; }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }

        .btn-register {
            background: #1a1a2e; 
            color: white;
            height: 50px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-register:hover {
            background: #4361ee;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="container-fluid g-0">
        <div class="row g-0">
            
            <div class="col-lg-7">
                <div class="register-section">
                    <div class="register-container">
                        <div class="mb-5">
                            <h3 class="brand-font fw-bold text-primary"><i class="fas fa-code-branch me-2"></i>Informatix.</h3>
                            <h2 class="fw-bold mt-4">Buat Akun Baru</h2>
                            <p class="text-muted">Mulai perjalanan karir IT kamu hari ini.</p>
                        </div>

                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger">Gagal mendaftar! Email mungkin sudah dipakai.</div>
                        <?php endif; ?>
                        
                        <?php if(isset($_GET['success'])): ?>
                            <div class="alert alert-success">
                                Akun berhasil dibuat! Silahkan <a href="login.php" class="fw-bold">Login disini</a>.
                            </div>
                        <?php endif; ?>

                        <form action="auth_process.php" method="POST">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted">Email Kampus/Pribadi</label>
                                <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                            </div>
                                <div class="row mb-3">
                                    <div class="mb-3"> <label class="form-label fw-bold small text-uppercase text-muted">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" required>
                                <label class="form-check-label small text-muted">
                                    Saya menyetujui <a href="#">Syarat & Ketentuan</a> Informatix Academy.
                                </label>
                            </div>

                            <button type="submit" name="register" class="btn btn-register w-100">
                                Daftar Sekarang <i class="fas fa-arrow-right ms-2"></i>
                            </button>

                            <div class="text-center mt-4">
                                <span class="text-muted small">Sudah punya akun?</span>
                                <a href="login.php" class="fw-bold text-primary text-decoration-none small">Login disini</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="register-sidebar">
                    <div></div> <div class="text-end">
                        <h2 class="fw-bold display-6">"Learning never exhausts the mind."</h2>
                        <p class="lead opacity-75">- Leonardo da Vinci</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>