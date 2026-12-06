<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'instructor') { header("Location: login.php"); exit; }

include_once 'config/Database.php';
include_once 'classes/Course.php';

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$totalEarnings = $course->countEarnings($_SESSION['user_id']);
$studentList = $course->getMyStudents($_SESSION['user_id']); 
$activePage = 'earnings';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pendapatan - Informatix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Outfit', sans-serif; }
        .sidebar { height: 100vh; background: #0f172a; color: white; position: fixed; width: 260px; padding-top: 20px; }
        .sidebar a { color: #94a3b8; padding: 15px 25px; text-decoration: none; display: block; font-weight: 500; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background: #1e293b; color: #38bdf8; border-left: 4px solid #38bdf8; }
        .main-content { margin-left: 260px; padding: 40px; }
        .earning-card { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; border-radius: 20px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3 class="text-center fw-bold mb-5"><i class="fas fa-terminal text-info me-2"></i>Informatix</h3>
        <a href="dashboard_instructor.php" class="<?php echo ($activePage=='dashboard')?'active':''; ?>"><i class="fas fa-chart-pie me-3 w-5"></i> Dashboard</a>
        <a href="students.php" class="<?php echo ($activePage=='students')?'active':''; ?>"><i class="fas fa-user-graduate me-3 w-5"></i> Siswa Saya</a>
        <a href="earnings.php" class="<?php echo ($activePage=='earnings')?'active':''; ?>"><i class="fas fa-wallet me-3 w-5"></i> Pendapatan</a>
        <a href="index.php" class="mt-5 border-top border-secondary border-opacity-25 pt-4"><i class="fas fa-external-link-alt me-3 w-5"></i> Lihat Website</a>
        <a href="logout.php" class="text-danger mt-2"><i class="fas fa-sign-out-alt me-3 w-5"></i> Logout</a>
    </div>

    <div class="main-content">
        <h2 class="fw-bold text-dark mb-4">Laporan Pendapatan</h2>
        
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card earning-card p-5 border-0 shadow">
                    <h5 class="opacity-75 mb-1">Total Pendapatan Bersih</h5>
                    <h1 class="display-4 fw-bold mb-0">Rp <?php echo number_format($totalEarnings); ?></h1>
                    <p class="mt-3 mb-0 text-success"><i class="fas fa-arrow-up me-1"></i> Update Realtime</p>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-3">Riwayat Transaksi Masuk</h5>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="p-3">Pembeli</th>
                        <th>Kursus</th>
                        <th>Tanggal</th>
                        <th class="text-end pe-4">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($studentList->num_rows > 0): ?>
                        <?php while ($row = $studentList->fetch_assoc()): ?>
                        <tr>
                            <td class="p-3 fw-bold"><?php echo $row['student_name']; ?></td>
                            <td><?php echo $row['course_title']; ?></td>
                            <td class="text-muted"><?php echo date('d M Y', strtotime($row['enroll_date'])); ?></td>
                            <td class="text-end pe-4 text-success fw-bold">+ IDR (Cek Katalog)</td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center py-4">Belum ada transaksi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>