<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'instructor') { header("Location: login.php"); exit; }

include_once 'config/Database.php';
include_once 'classes/Course.php';

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$studentList = $course->getMyStudents($_SESSION['user_id']);
$activePage = 'students'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Siswa Saya - Informatix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Outfit', sans-serif; }
        .sidebar { height: 100vh; background: #0f172a; color: white; position: fixed; width: 260px; padding-top: 20px; }
        .sidebar a { color: #94a3b8; padding: 15px 25px; text-decoration: none; display: block; font-weight: 500; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background: #1e293b; color: #38bdf8; border-left: 4px solid #38bdf8; }
        .main-content { margin-left: 260px; padding: 40px; }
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
        <h2 class="fw-bold text-dark mb-4">Daftar Siswa</h2>
        
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="p-4">Nama Siswa</th>
                            <th>Email</th>
                            <th>Kursus yang Diambil</th>
                            <th>Tanggal Join</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($studentList->num_rows > 0): ?>
                            <?php while ($row = $studentList->fetch_assoc()): ?>
                            <tr>
                                <td class="p-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <?php echo strtoupper(substr($row['student_name'], 0, 1)); ?>
                                        </div>
                                        <span class="fw-bold"><?php echo $row['student_name']; ?></span>
                                    </div>
                                </td>
                                <td class="text-muted"><?php echo $row['email']; ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo $row['course_title']; ?></span></td>
                                <td class="text-muted"><?php echo date('d M Y', strtotime($row['enroll_date'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada siswa yang mendaftar.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>