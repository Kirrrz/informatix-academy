<?php
session_start();
include_once 'config/Database.php';
include_once 'classes/Course.php';

if (!isset($_SESSION['user_id'])) { die("Akses Ditolak."); }

$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : die("Kursus tidak ditemukan.");
$user_id = $_SESSION['user_id'];

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

if (!$course->isEnrolled($user_id, $course_id)) {
    die("Anda belum terdaftar di kursus ini. Beli dulu bro!");
}

$dataKursus = $course->getById($course_id);
$namaSiswa = $_SESSION['nama'];
$namaKursus = $dataKursus['title'];
$tanggal = date("d F Y"); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Sertifikat - <?php echo $namaKursus; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Poppins:wght@300;600&display=swap" rel="stylesheet">
    <style>
        body, html { margin: 0; padding: 0; height: 100%; background: #f0f0f0; font-family: 'Poppins', sans-serif; }
        .cert-container {
            width: 900px; height: 600px; padding: 20px; text-align: center;
            border: 10px solid #787878; background: #fff; position: relative;
            margin: 40px auto; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .cert-border {
            width: 100%; height: 100%; border: 2px solid #787878;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
        }
        .logo { font-size: 24px; font-weight: bold; color: #4361ee; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 2px; }
        h1 { font-family: 'Pinyon Script', cursive; font-size: 60px; margin: 10px 0; color: #333; }
        .subtitle { font-size: 18px; color: #666; margin-bottom: 30px; }
        .student-name { font-size: 32px; font-weight: bold; border-bottom: 2px solid #ccc; padding: 0 40px 10px; margin-bottom: 20px; display: inline-block; color: #000; }
        .course-title { font-size: 24px; font-weight: 600; color: #4361ee; margin: 10px 0 40px; }
        .footer { display: flex; justify-content: space-between; width: 80%; margin-top: 40px; font-size: 14px; color: #666; }
        .signature { border-top: 1px solid #999; padding-top: 10px; width: 200px; }
        
        @media print {
            body * { visibility: hidden; }
            .cert-container, .cert-container * { visibility: visible; }
            .cert-container { position: absolute; left: 0; top: 0; margin: 0; box-shadow: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="cert-container">
        <div class="cert-border">
            <div class="logo"><i class="fas fa-certificate"></i> Informatix Academy</div>
            
            <p class="subtitle">Sertifikat ini diberikan kepada:</p>
            <div class="student-name"><?php echo $namaSiswa; ?></div>
            
            <p class="subtitle" style="margin-top:20px;">Atas partisipasinya menyelesaikan kursus:</p>
            <div class="course-title"><?php echo $namaKursus; ?></div>
            
            <div class="subtitle">Diberikan pada tanggal <?php echo $tanggal; ?></div>

            <div class="footer">
                <div class="signature">
                    <b>System Generated</b><br>Verification ID
                </div>
                <div class="signature">
                    <b>Informatix CEO</b><br>Head of Education
                </div>
            </div>
        </div>
    </div>

    <div style="text-align:center; margin-top:20px;" class="no-print">
        <button onclick="window.print()" style="padding:10px 20px; background:#4361ee; color:white; border:none; cursor:pointer; font-weight:bold; border-radius:5px;">
            Cetak Sertifikat (PDF)
        </button>
    </div>
</body>
</html>