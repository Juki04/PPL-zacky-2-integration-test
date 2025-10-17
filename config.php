<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'films';

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi validasi input
function validateInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}

// Fungsi generate slug
function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// Fungsi upload file
function uploadFile($file, $allowed_types = ['jpg', 'jpeg', 'png', 'gif'], $max_size = 5 * 1024 * 1024) {
    $target_dir = "uploads/";
    
    // Buat direktori jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = uniqid() . '_' . basename($file["name"]);
    $target_file = $target_dir . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi tipe file
    if (!in_array($file_type, $allowed_types)) {
        return ['error' => 'Tipe file tidak diizinkan'];
    }

    // Validasi ukuran file
    if ($file["size"] > $max_size) {
        return ['error' => 'Ukuran file terlalu besar'];
    }

    // Upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ['success' => true, 'file_path' => $target_file];
    } else {
        return ['error' => 'Gagal upload file'];
    }
}

// Fungsi format tanggal indonesia
function formatTanggalIndonesia($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $date = strtotime($tanggal);
    $formatted = date('d', $date) . ' ' . $bulan[(int)date('m', $date)] . ' ' . date('Y', $date);
    return $formatted;
}

// Fungsi generate rating stars
function generateRatingStars($rating) {
    $full_stars = floor($rating);
    $half_star = ($rating - $full_stars) >= 0.5 ? 1 : 0;
    $empty_stars = 5 - $full_stars - $half_star;

    $stars = '';
    for ($i = 0; $i < $full_stars; $i++) {
        $stars .= '<i class="fas fa-star text-warning"></i>';
    }
    
    if ($half_star) {
        $stars .= '<i class="fas fa-star-half-alt text-warning"></i>';
    }
    
    for ($i = 0; $i < $empty_stars; $i++) {
        $stars .= '<i class="far fa-star text-warning"></i>';
    }

    return $stars;
}

// Fungsi notifikasi
function setNotification($type, $message) {
    $_SESSION['notification'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Fungsi tampilkan notifikasi
function showNotification() {
    if (isset($_SESSION['notification'])) {
        $notification = $_SESSION['notification'];
        $alert_type = $notification['type'] == 'success' ? 'success' : 'danger';
        
        echo "<div class='alert alert-{$alert_type} alert-dismissible fade show' role='alert'>
                {$notification['message']}
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
        
        // Hapus notifikasi setelah ditampilkan
        unset($_SESSION['notification']);
    }
}

// Fungsi pembatas kata
function limitWords($text, $limit = 20) {
    $words = explode(' ', $text);
    return implode(' ', array_slice($words, 0, $limit)) . 
           (count($words) > $limit ? '...' : '');
}
?>