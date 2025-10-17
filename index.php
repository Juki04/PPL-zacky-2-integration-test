<?php
session_start();
include 'config.php';

// Konfigurasi Pagination
$limit = 6; // Jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

// Query untuk menghitung total data
$total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM films 
               WHERE judul LIKE '%$search%' OR genre LIKE '%$search%'");
$total = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total / $limit);

// Query untuk mengambil data dengan pagination dan pencarian
$query = mysqli_query($koneksi, "SELECT * FROM films 
          WHERE judul LIKE '%$search%' OR genre LIKE '%$search%' 
          LIMIT $limit OFFSET $offset");

// Konversi hasil query ke array films
$films = [];
while ($film = mysqli_fetch_assoc($query)) {
    $films[] = $film;
}

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    
    // Konfirmasi penghapusan
    $delete_query = "DELETE FROM films WHERE id='$id'";
    if (mysqli_query($koneksi, $delete_query)) {
        setNotification('success', 'Film berhasil dihapus');
        header("Location: index.php");
        exit();
    } else {
        setNotification('error', 'Gagal menghapus film');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Film - Dashboard</title>
    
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
            font-family: 'Inter', sans-serif;
        }

        .modern-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .modern-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .film-card {
            position: relative;
            overflow: hidden;
        }

        .film-card .overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            overflow: hidden;
            width: 100%;
            height: 0;
            transition: 0.5s ease;
        }

        .film-card:hover .overlay {
            height: 100%;
        }
    </style>
</head>
<body>
    <div class="container-fluid px-4 py-5">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky">
                    <ul class="nav nav-pills flex-column mb-4">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">
                                <i class="fas fa-film me-2"></i> Film Koleksi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="tambah.php">
                                <i class="fas fa-plus me-2"></i> Tambah Film
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h2">Koleksi Film Saya</h1>
                    
                    <!-- Search Container -->
                    <form method="GET" class="d-flex">
                        <div class="input-group">
                            <input type="search" name="search" class="form-control" 
                                   placeholder="Cari film..." 
                                   value="<?= htmlspecialchars($search) ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Notifikasi -->
                <?php showNotification(); ?>

                <!-- Film Grid -->
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php if (empty($films)): ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                Tidak ada film ditemukan
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach($films as $film): ?>
                        <div class="col">
                            <div class="card modern-card film-card">
                                <!-- Gunakan poster default jika tidak ada -->
                                <img src="<?= !empty($film['poster']) ? $film['poster'] : 'default-poster.jpg' ?>" 
                                     class="card-img-top" alt="Film Poster" style="height: 300px; object-fit: cover;">
                                
                                <div class="overlay p-3 text-white">
                                    <h5 class="card-title"><?= htmlspecialchars($film['judul']) ?></h5>
                                    <p class="card-text">
                                        <span class="badge bg-warning text-dark">
                                            <?= htmlspecialchars($film['genre']) ?>
                                        </span>
                                        <span class="badge bg-info">
                                            <?= htmlspecialchars($film['tahun']) ?>
                                        </span>
                                    </p>
                                    <div class="d-flex justify-content-between mt-3">
                                        <a href="edit.php?id=<?= $film['id'] ?>" 
                                           class="btn btn-sm btn-outline-light">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="index.php?hapus=<?= $film['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Yakin ingin menghapus film?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                    <div class="mt-2"> <?= generateRatingStars($film['rating']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mt-4">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= htmlspecialchars($search) ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&search=<?= htmlspecialchars($search) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= htmlspecialchars($search) ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </main>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>