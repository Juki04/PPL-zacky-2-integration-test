<?php
session_start();
include 'config.php';

// Ambil data film berdasarkan ID
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM films WHERE id='$id'");
$film = mysqli_fetch_assoc($query);

// Proses edit film
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = validateInput($_POST['judul']);
    $genre = validateInput($_POST['genre']);
    $tahun = (int)$_POST['tahun'];
    $rating = (float)$_POST['rating'];
    
    // Upload poster (opsional)
    $poster_path = $film['poster'];
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $upload_result = uploadFile($_FILES['poster']);
        if (isset($upload_result['success'])) {
            $poster_path = $upload_result['file_path'];
        } else {
            setNotification('error', $upload_result['error']);
        }
    }

    // Validasi dan simpan ke database
    $errors = [];
    
    if (empty($judul)) {
        $errors[] = "Judul film harus diisi";
    }

    if ($tahun < 1900 || $tahun > date('Y')) {
        $errors[] = "Tahun tidak valid";
    }

    if (empty($errors)) {
        $slug = generateSlug($judul);
        
        $query = "UPDATE films SET judul='$judul', slug='$slug', genre='$genre', tahun='$tahun', rating='$rating', poster='$poster_path' WHERE id='$id'";
        
        if (mysqli_query($koneksi, $query)) {
            setNotification('success', 'Film berhasil diperbarui');
            header("Location: index.php");
            exit();
        } else {
            setNotification('error', 'Gagal memperbarui film');
        }
    } else {
        $_SESSION['form_errors'] = $errors;
    }
}

// Ambil error dari session jika ada
$form_errors = isset($_SESSION['form_errors']) ? $_SESSION['form_errors'] : [];
unset($_SESSION['form_errors']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #6a11cb;
            --secondary-color: #2575fc;
        }

        body {
            background-color: #f4f6f9;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 30px;
            width: 100%;
            max-width: 500px;
        }

        /* Tambahkan custom style untuk form */
        .form-floating > label {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container py- 5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-gradient text-blue text-center py-3">
                        <h3 class="mb-0">Edit Film</h3>
                    </div>
                    <div class="card-body">
                        <?php showNotification(); ?>
                        <?php if (!empty($form_errors)): ?>
                            <div class="alert alert-danger">
                                <ul>
                                    <?php foreach ($form_errors as $error): ?>
                                        <li><?= $error ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <form action="edit.php?id=<?= $film['id'] ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Film</label>
                                <input type="text" class="form-control" id="judul" name="judul" value="<?= htmlspecialchars($film['judul']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="genre" class="form-label">Genre</label>
                                <input type="text" class="form-control" id="genre" name="genre" value="<?= htmlspecialchars($film['genre']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun</label>
                                <input type="number" class="form-control" id="tahun" name="tahun" value="<?= htmlspecialchars($film['tahun']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating</label>
                                <input type="number" class="form-control" id="rating" name="rating" value="<?= htmlspecialchars($film['rating']) ?>" min="1" max="10" required>
                            </div>
                            <div class="mb-3">
                                <label for="poster" class="form-label">Poster Film (opsional)</label>
                                <input type="file" class="form-control" id="poster" name="poster" accept="image/*">
                                <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah poster.</small>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>