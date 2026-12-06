<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'instructor') {
    header("Location: login.php");
    exit;
}

include_once 'config/Database.php';
include_once 'classes/Course.php';

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

if (isset($_POST['submit_course'])) {
    $instructor_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $price = $_POST['price'];
    $desc  = $_POST['description'];
    
    $image = "default.jpg"; 
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        $target_dir = "assets/img/";
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $fileName;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $fileName;
        }
    }

    if ($course->create($instructor_id, $title, $desc, $price, $image)) {
        header("Location: dashboard_instructor.php?success=1");
        exit;
    }
}

$myCourses = $course->getByInstructorID($_SESSION['user_id']);
$totalCourses = $course->countByInstructor($_SESSION['user_id']);
$totalStudents = $course->countStudents($_SESSION['user_id']); 
$totalEarnings = $course->countEarnings($_SESSION['user_id']); 

$activePage = 'dashboard'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Instructor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Outfit', sans-serif; }
        .sidebar { height: 100vh; background: #0f172a; color: white; position: fixed; width: 260px; padding-top: 20px; z-index: 100; }
        .sidebar a { color: #94a3b8; padding: 15px 25px; text-decoration: none; display: block; font-weight: 500; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background: #1e293b; color: #38bdf8; border-left: 4px solid #38bdf8; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-stat { border: none; border-radius: 16px; background: white; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3 class="text-center fw-bold mb-5"><i class="fas fa-terminal text-info me-2"></i>Informatix</h3>
        
        <a href="dashboard_instructor.php" class="<?php echo ($activePage=='dashboard')?'active':''; ?>">
            <i class="fas fa-chart-pie me-3 w-5"></i> Dashboard
        </a>
        <a href="students.php" class="<?php echo ($activePage=='students')?'active':''; ?>">
            <i class="fas fa-user-graduate me-3 w-5"></i> Siswa Saya
        </a>
        <a href="earnings.php" class="<?php echo ($activePage=='earnings')?'active':''; ?>">
            <i class="fas fa-wallet me-3 w-5"></i> Pendapatan
        </a>
        
        <a href="index.php" class="mt-5 border-top border-secondary border-opacity-25 pt-4">
            <i class="fas fa-external-link-alt me-3 w-5"></i> Lihat Website
        </a>
        <a href="logout.php" class="text-danger mt-2">
            <i class="fas fa-sign-out-alt me-3 w-5"></i> Logout
        </a>
    </div>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold text-dark">Dashboard Overview</h2>
                <p class="text-secondary">Kelola materi pembelajaran IT kamu disini.</p>
            </div>
            <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                <i class="fas fa-plus-circle me-2"></i> Buat Kursus Baru
            </button>
        </div>

        <div class="row mb-5 g-4">
            <div class="col-md-4">
                <div class="card card-stat p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small fw-bold text-uppercase">Total Kursus</p>
                            <h2 class="fw-bold mb-0 text-dark"><?php echo $totalCourses; ?></h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3"><i class="fas fa-book fs-4"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small fw-bold text-uppercase">Total Siswa</p>
                            <h2 class="fw-bold mb-0 text-dark"><?php echo number_format($totalStudents); ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-3"><i class="fas fa-users fs-4"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small fw-bold text-uppercase">Pendapatan</p>
                            <h2 class="fw-bold mb-0 text-dark">Rp <?php echo number_format($totalEarnings); ?></h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3"><i class="fas fa-coins fs-4"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white p-4 border-bottom">
                <h5 class="fw-bold mb-0">Kelola Kursus</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Thumbnail</th>
                            <th>Judul Kursus</th>
                            <th>Harga</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($myCourses->num_rows > 0): ?>
                            <?php $no = 1; while ($row = $myCourses->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4"><?php echo $no++; ?></td>
                                <td>
                                    <img src="assets/img/<?php echo $row['image']; ?>" class="rounded-3 border" width="60" height="40" style="object-fit: cover;">
                                </td>
                                <td>
                                    <span class="fw-bold text-dark d-block"><?php echo $row['title']; ?></span>
                                </td>
                                <td class="fw-bold text-primary">Rp <?php echo number_format($row['price']); ?></td>
                                <td class="text-end pe-4">
                                    <a href="edit_course.php?id=<?php echo $row['id']; ?>" class="btn btn-light btn-sm text-primary me-1"><i class="fas fa-edit"></i></a>
                                    <a href="delete_course.php?id=<?php echo $row['id']; ?>" class="btn btn-light btn-sm text-danger" onclick="return confirm('Hapus kursus ini?');"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-5">Belum ada kursus.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addCourseModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Materi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Judul Kursus</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Harga (Rp)</label>
                                <input type="number" name="price" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Gambar</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0 pe-4 pb-4">
                        <button type="submit" name="submit_course" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>