<?php
session_start(); 

include_once 'config/Database.php';
include_once 'classes/Course.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if(!$db) {
        throw new Exception("Koneksi Database Gagal!");
    }

    $courseObj = new Course($db);

    if (isset($_GET['q']) && !empty($_GET['q'])) {
        $keyword = $_GET['q'];
        $daftarKursus = $courseObj->search($keyword); 
        $isSearch = true;
    } else {
        $daftarKursus = $courseObj->getAll(); 
        $keyword = "";
        $isSearch = false;
    }

} catch (Exception $e) {
    $dbError = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informatix Academy - Future Tech Skills</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4cc9f0;
            --dark-bg: #0b0f19;
            --card-bg: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fc;
            overflow-x: hidden;
        }

        h1, h2, h3, .brand-font {
            font-family: 'Outfit', sans-serif;
        }

        .navbar-glass {
            background: rgba(11, 15, 25, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 15px 0;
            transition: 0.3s;
        }

        .hero-wrapper {
            background-color: var(--dark-bg);
            position: relative;
            padding: 160px 0 100px 0;
            color: white;
            overflow: hidden;
        }
        
        .blob {
            position: absolute;
            filter: blur(90px);
            opacity: 0.35;
            z-index: 0;
            border-radius: 50%;
        }
        .blob-1 { top: -15%; left: -15%; width: 600px; height: 600px; background: var(--primary-color); }
        .blob-2 { bottom: 5%; right: -10%; width: 500px; height: 500px; background: var(--accent-color); }

        .hero-img {
            animation: float 6s ease-in-out infinite;
            z-index: 2;
            position: relative;
            border: 2px solid rgba(255,255,255,0.1);
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .stats-box {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            margin-top: -70px;
            position: relative;
            z-index: 10;
        }

        .card-course {
            border: none;
            border-radius: 24px;
            background: white;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }
        
        .card-course:hover {
            transform: translateY(-12px) scale(1.01);
            box-shadow: 0 25px 50px rgba(67, 97, 238, 0.2);
        }

        .category-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.95);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 800;
            color: var(--primary-color);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            z-index: 2;
        }

        .btn-glow {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border: none;
            color: white;
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 600;
            letter-spacing: 1px;
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.5);
            transition: 0.3s;
        }
        .btn-glow:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(67, 97, 238, 0.7);
            color: white;
        }

    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-glass fixed-top">
        <div class="container">
            <a class="navbar-brand brand-font fs-3 fw-bold d-flex align-items-center" href="index.php">
                <i class="fas fa-code-branch text-accent me-2 fs-2"></i> Informatix
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center fw-medium">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item px-2"><a class="nav-link" href="#katalog">Katalog</a></li>
                    
                    <li class="nav-item ms-4">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <div class="dropdown">
                                <button class="btn btn-primary rounded-pill px-4 fw-bold dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle me-2"></i> <?php echo substr($_SESSION['nama'], 0, 10); ?>..
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end mt-2 shadow border-0 rounded-4 p-2">
                                    <li><a class="dropdown-item rounded-3" href="dashboard_student.php"><i class="fas fa-tachometer-alt me-2 text-primary"></i> Ke Dashboard</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item rounded-3 text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a class="btn btn-outline-light rounded-pill px-4 fw-bold" href="login.php">Masuk Akun</a>
                        <?php endif; ?>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-wrapper">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        
        <div class="container position-relative z-2">
            <?php if(isset($dbError)): ?>
                <div class="alert alert-danger mb-5 fw-bold">
                    <i class="fas fa-exclamation-triangle me-2"></i> Error: <?php echo $dbError; ?>
                </div>
            <?php endif; ?>

            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-duration="1000">
                    <span class="text-accent fw-bold letter-spacing-2 text-uppercase">
                        <i class="fas fa-rocket me-2"></i>The Future of IT Learning
                    </span>
                    <h1 class="display-3 fw-bolder mb-4 mt-3 lh-sm">
                        Bangun Karir <span class="text-accent">Digital</span> <br> Impianmu Disini.
                    </h1>
                    <p class="lead text-white-50 mb-5 pe-lg-5">
                        Akses kurikulum standar industri di bidang Software Engineering, Cyber Security, dan Data Science. Belajar langsung dari praktisi ahli.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#katalog" class="btn btn-glow btn-lg">Mulai Belajar Sekarang</a>
                        <a href="#" class="btn btn-outline-light rounded-pill px-4 py-3 d-flex align-items-center fw-bold">
                            <i class="far fa-circle-play me-2 fs-4"></i> Lihat Alur Belajar
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 text-center" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Coding Setup" 
                         class="img-fluid hero-img rounded-4 shadow-lg w-100"
                         onerror="this.src='https://via.placeholder.com/800x600/0b0f19/ffffff?text=Image+Load+Error'">
                </div>
            </div>
        </div>
    </section>

    <div class="container mb-5 pb-5">
        <div class="stats-box" data-aos="fade-up" data-aos-offset="50" data-aos-delay="400">
            <div class="row text-center">
                <div class="col-md-4 border-end py-2">
                    <h2 class="fw-bolder brand-font text-dark display-5">2.5k+</h2>
                    <p class="text-muted fw-bold mb-0 text-uppercase letter-spacing-1 smaller">Active Students</p>
                </div>
                <div class="col-md-4 border-end py-2">
                    <h2 class="fw-bolder brand-font text-primary display-5">120+</h2>
                    <p class="text-muted fw-bold mb-0 text-uppercase letter-spacing-1 smaller">Premium Modules</p>
                </div>
                <div class="col-md-4 py-2">
                    <h2 class="fw-bolder brand-font text-success display-5">4.9/5</h2>
                    <p class="text-muted fw-bold mb-0 text-uppercase letter-spacing-1 smaller">Average Rating</p>
                </div>
            </div>
        </div>
    </div>

    <section id="katalog" class="container py-5 mt-5">
        <div class="row mb-5 align-items-end" data-aos="fade-up">
            <div class="col-md-6">
                <h6 class="text-primary fw-bold text-uppercase letter-spacing-2 mb-3">
                    <i class="fas fa-graduation-cap me-2"></i>Upgrade Skill
                </h6>
                <h2 class="fw-bolder brand-font text-dark display-5">
                    Kursus <span class="text-primary">Unggulan</span>
                </h2>
            </div>
            
            <div class="col-md-6">
                <form action="index.php" method="GET" class="d-flex gap-2">
                    <input type="text" name="q" class="form-control form-control-lg rounded-pill border-2 px-4" 
                           placeholder="Cari Python, Web, Java..." value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="fas fa-search"></i>
                    </button>
                    <?php if($isSearch): ?>
                        <a href="index.php#katalog" class="btn btn-outline-danger rounded-pill px-3 fw-bold d-flex align-items-center" title="Reset Pencarian">
                            <i class="fas fa-times"></i>
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <?php if (isset($daftarKursus) && $daftarKursus->num_rows > 0): ?>
                <?php $delay = 100; ?>
                <?php while ($row = $daftarKursus->fetch_assoc()): ?>
                    
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                        <div class="card card-course h-100 position-relative">
                            
                            <div style="height: 240px; overflow: hidden; position: relative;">
                                <img src="assets/img/<?php echo $row['image']; ?>?v=<?php echo time(); ?>" 
                                     class="w-100 h-100" 
                                     style="object-fit: cover; object-position: center;"
                                     alt="<?php echo $row['title']; ?>">
                                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.05);"></div>
                            </div>
                            
                            <div class="category-badge">
                                IDR <?php echo number_format($row['price']/1000, 0); ?>K
                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex align-items-center mb-3">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row['instructor_name']); ?>&background=4361ee&color=fff" class="rounded-circle me-2" width="35" height="35">
                                    <small class="fw-bold text-dark"><?php echo $row['instructor_name']; ?></small>
                                    <small class="text-muted ms-auto"><i class="fas fa-video me-1"></i> 24 Video</small>
                                </div>

                                <h4 class="fw-bold mb-3 brand-font text-dark lh-sm"><?php echo $row['title']; ?></h4>
                                
                                <p class="text-muted small mb-4 flex-grow-1 lh-base">
                                    <?php echo substr($row['description'], 0, 90) . '...'; ?>
                                </p>

                                <div class="border-top pt-4 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-warning small mb-1">
                                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                        </div>
                                        <small class="text-muted fw-bold">4.9 (120 Review)</small>
                                    </div>
                                    
                                    <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'student'): ?>
                                        <a href="enroll_process.php?id=<?php echo $row['id']; ?>" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" onclick="return confirm('Beli kursus ini?');">
                                            Beli <i class="fas fa-shopping-cart ms-1 small"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-outline-primary rounded-pill px-4 fw-bold shadow-sm">
                                            Detail <i class="fas fa-chevron-right ms-1 small"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php $delay += 150; ?>

                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 py-5 text-center">
                    <div class="bg-white p-5 rounded-4 shadow-sm d-inline-block">
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/search-result-not-found-2130355-1800920.png" width="200" class="mb-3 opacity-75">
                        <h4 class="fw-bold text-dark">Ups, Hasil Tidak Ditemukan!</h4>
                        <p class="text-muted mb-4">Coba cari dengan kata kunci lain, misal: "Web", "Java", atau "Algoritma".</p>
                        <a href="index.php#katalog" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua Kursus</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="bg-dark text-white pt-5 pb-3 mt-5">
        <div class="container pt-4">
            <div class="row gx-5">
                <div class="col-lg-4 mb-5">
                    <h3 class="brand-font fw-black mb-4 d-flex align-items-center">
                        <i class="fas fa-code-branch text-accent me-2"></i> Informatix.
                    </h3>
                    <p class="text-secondary pe-lg-5">
                        Platform edukasi teknologi terdepan yang mencetak talenta digital siap kerja dengan kurikulum berbasis proyek nyata.
                    </p>
                </div>
                <div class="col-lg-2 col-6 mb-4">
                    <h6 class="fw-bold mb-4 text-white text-uppercase letter-spacing-1">Company</h6>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-3"><a href="#" class="text-decoration-none text-secondary hover-accent transition-all">About Us</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none text-secondary hover-accent transition-all">Careers</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6 mb-4">
                    <h6 class="fw-bold mb-4 text-white text-uppercase letter-spacing-1">Resources</h6>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-3"><a href="#" class="text-decoration-none text-secondary hover-accent transition-all">Community</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none text-secondary hover-accent transition-all">Video Guides</a></li>
                    </ul>
                </div>
                 <div class="col-lg-4 mb-4">
                    <h6 class="fw-bold mb-4 text-white text-uppercase letter-spacing-1">Subscribe Newsletter</h6>
                    <div class="input-group mb-3 bg-dark border border-secondary rounded-pill overflow-hidden p-1">
                        <input type="text" class="form-control bg-transparent border-0 text-white shadow-none ps-3" placeholder="Email address...">
                        <button class="btn btn-primary rounded-pill px-4 fw-bold" type="button">Subscribe</button>
                    </div>
                </div>
            </div>
            <hr class="border-secondary opacity-25 my-5">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start text-secondary small mb-3 mb-md-0">
                    &copy; 2025 Informatix Academy. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out-cubic',
            once: true,
            offset: 50
        });
    </script>
</body>
</html>