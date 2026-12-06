<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit;
}

include_once 'config/Database.php';
include_once 'classes/Course.php';

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$myCourses = $course->getEnrolledCourses($_SESSION['user_id']);

$enrolledIDs = [];
if ($myCourses && $myCourses->num_rows > 0) {
    while($row = $myCourses->fetch_assoc()) {
        $enrolledIDs[] = $row['id']; 
    }
    $myCourses->data_seek(0);
}

$allCourses = $course->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Student Learning Area - Informatix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f0f2f5; font-family: 'Outfit', sans-serif; }
        
        .sidebar {
            height: 100vh;
            background: #ffffff;
            color: #333;
            position: fixed;
            width: 250px;
            padding-top: 20px;
            border-right: 1px solid #eee;
            z-index: 100;
        }
        .sidebar a {
            color: #555;
            padding: 15px 25px;
            text-decoration: none;
            display: block;
            font-weight: 500;
            transition: 0.3s;
            border-radius: 0 25px 25px 0;
            margin-right: 15px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #eef2ff;
            color: #4361ee;
        }
        
        .main-content { margin-left: 250px; padding: 30px; }
        
        .card-course {
            border: none;
            border-radius: 15px;
            background: white;
            transition: 0.3s;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .card-course:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        
        .nav-pills .nav-link.active {
            background-color: #4361ee;
            border-radius: 50px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3 class="px-4 fw-bold mb-5 text-primary">
            <i class="fas fa-graduation-cap me-2"></i>Informatix
        </h3>
        <a href="#" class="active"><i class="fas fa-play-circle me-3"></i> My Learning</a>
        <a href="index.php"><i class="fas fa-globe me-3"></i> Website Utama</a>
        <a href="logout.php" class="text-danger mt-5"><i class="fas fa-sign-out-alt me-3"></i> Logout</a>
    </div>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold">Selamat Belajar, <?php echo $_SESSION['nama']; ?>! 👋</h2>
                <p class="text-muted">Lanjutkan progres belajarmu hari ini.</p>
            </div>
            <div class="bg-white p-2 rounded-pill shadow-sm px-3 d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['nama']); ?>&background=random" class="rounded-circle me-2" width="35">
                <span class="fw-bold small text-dark">Student Account</span>
            </div>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong> Kamu sudah terdaftar di kursus baru. Selamat belajar!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active px-4 fw-bold" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-my-courses">
                    Kursus Saya
                </button>
            </li>
            <li class="nav-item ms-2">
                <button class="nav-link px-4 fw-bold" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-catalog">
                    Katalog Lengkap
                </button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            
            <div class="tab-pane fade show active" id="pills-my-courses">
                <div class="row g-4">
                    <?php if ($myCourses && $myCourses->num_rows > 0): ?>
                        <?php while ($row = $myCourses->fetch_assoc()): ?>
                        <div class="col-md-4">
                            <div class="card card-course h-100">
                                <div style="height: 180px; overflow: hidden;">
                                    <img src="assets/img/<?php echo $row['image']; ?>" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                                <div class="card-body p-4 d-flex flex-column">
                                    <span class="badge bg-success mb-2 w-auto me-auto">Aktif</span>
                                    <h5 class="fw-bold mb-2"><?php echo $row['title']; ?></h5>
                                    <p class="text-muted small">Instr: <?php echo $row['instructor_name']; ?></p>
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between small text-muted mb-1">
                                            <span>Progress</span>
                                            <span>100%</span>
                                        </div>
                                        <div class="progress mb-3" style="height: 6px;">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                                        </div>
                                        
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-primary flex-grow-1 rounded-pill fw-bold">
                                                <i class="fas fa-play me-2"></i> Belajar
                                            </button>
                                            <a href="certificate.php?course_id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-outline-dark rounded-pill" title="Cetak Sertifikat" style="width: 50px;">
                                                <i class="fas fa-certificate"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" width="200" class="mb-3">
                            <h5 class="text-muted">Kamu belum ikut kursus apapun.</h5>
                            <p>Cek Katalog dan mulai belajar skill baru!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="tab-pane fade" id="pills-catalog">
                <div class="row g-4">
                    <?php 
                        $counter = 0; 
                    ?>
                    <?php if ($allCourses && $allCourses->num_rows > 0): ?>
                        <?php $allCourses->data_seek(0); ?>
                        <?php while ($row = $allCourses->fetch_assoc()): ?>
                        
                        <?php  
                            if (in_array($row['id'], $enrolledIDs)) {
                                continue; 
                            }
                            $counter++; 
                        ?>

                        <div class="col-md-3">
                            <div class="card card-course h-100 border">
                                <div style="height: 150px; overflow: hidden;">
                                    <img src="assets/img/<?php echo $row['image']; ?>" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                                <div class="card-body p-3 d-flex flex-column">
                                    <h6 class="fw-bold mb-1"><?php echo $row['title']; ?></h6>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success px-2 py-1 rounded-pill">
                                            <i class="fas fa-check-circle me-1"></i> GRATIS AKSES
                                        </span>
                                        <small class="text-decoration-line-through text-muted ms-2" style="font-size: 11px;">Rp 500.000</small>
                                    </div>
                                    
                                    <a href="enroll_process.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm mt-auto rounded-pill fw-bold" onclick="return confirm('Daftar kelas ini sekarang?');">
                                        <i class="fas fa-sign-in-alt me-1"></i> Daftar Kelas
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>

                        <?php if ($counter == 0): ?>
                            <div class="col-12 text-center py-5">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/checked-2130369-1800933.png" width="150" class="mb-3">
                                <h5 class="text-muted fw-bold">Wow, Luar Biasa! 🔥</h5>
                                <p class="text-muted">Kamu sudah mengambil SEMUA kursus yang tersedia.<br>Tunggu materi baru dari dosen ya!</p>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <h5 class="text-muted">Belum ada kursus yang tersedia saat ini.</h5>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>