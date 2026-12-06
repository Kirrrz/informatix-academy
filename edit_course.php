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

if(isset($_GET['id'])) {
    $data = $course->getById($_GET['id']);
} else {
    header("Location: dashboard_instructor.php");
    exit;
}

if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $image = "";
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        $target_dir = "assets/img/";
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $fileName;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $fileName;
        }
    }

    if($course->update($id, $title, $desc, $price, $image)) {
        header("Location: dashboard_instructor.php?msg=updated");
    } else {
        echo "Gagal update!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Kursus - Informatix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow border-0 rounded-4 mx-auto" style="max-width: 600px;">
            <div class="card-header bg-white p-4">
                <h4 class="fw-bold mb-0">Edit Kursus</h4>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Kursus</label>
                        <input type="text" name="title" class="form-control" value="<?php echo $data['title']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga</label>
                        <input type="number" name="price" class="form-control" value="<?php echo $data['price']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Ganti Gambar (Opsional)</label>
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4" required><?php echo $data['description']; ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="dashboard_instructor.php" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" name="update" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
