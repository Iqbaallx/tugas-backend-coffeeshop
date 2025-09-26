<?php
// BLOK PHP UNTUK MEMPROSES FORM
// Kode ini akan berjalan HANYA JIKA ada data yang dikirim dengan metode POST

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- 1. KONEKSI DATABASE ---
    $dbHost = 'localhost';
    $dbUser = 'root';
    $dbPass = '';
    $dbName = 'be-coffeeshop';

    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($conn->connect_error) {
        die("Koneksi Gagal: " . $conn->connect_error);
    }

    // --- 2. AMBIL DATA DAN SIMPAN ---
    $product_name = htmlspecialchars($_POST['product_name']);
    $category = htmlspecialchars($_POST['category']);
    $size = htmlspecialchars($_POST['size']);
    $description = htmlspecialchars($_POST['description']);
    $availability = isset($_POST['availability']) ? implode(',', $_POST['availability']) : '';

    $stmt = $conn->prepare("INSERT INTO products (product_name, category, availability, size, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $product_name, $category, $availability, $size, $description);

    // Eksekusi dan langsung redirect jika berhasil
    if ($stmt->execute()) {
        // Berhasil! Arahkan kembali ke halaman ini (index.php)
        header('Location: index.php');
        exit();
    } else {
        // Jika gagal, tampilkan error.
        // Untuk proyek nyata, error ini sebaiknya dicatat di log, bukan ditampilkan ke user.
        die("Error saat menyimpan data: " . $stmt->error);
    }
    
    $stmt->close();
    $conn->close();
}

// BLOK PHP UNTUK MENAMPILKAN FORM
// Kode di bawah ini akan selalu berjalan untuk menampilkan halaman HTML.
require_once 'Form.php'; // Pastikan nama file class-nya benar 'Form.php'

// Arahkan 'action' ke file ini sendiri (kosong atau 'index.php')
$productForm = new Form('index.php', 'POST'); 

// Tambahkan elemen-elemen form
$productForm->addTextField('product_name', 'Nama Produk');
$productForm->addRadioGroup('category', 'Kategori', [
    'Coffee' => 'Kopi',
    'Non-Coffee' => 'Non-Kopi',
    'Snack' => 'Makanan Ringan'
]);
$productForm->addCheckboxGroup('availability', 'Ketersediaan', [
    'Dine-in' => 'Makan di Tempat',
    'Takeaway' => 'Bawa Pulang',
]);
$productForm->addSelectField('size', 'Ukuran Gelas', [
    'Small' => 'Kecil',
    'Medium' => 'Sedang',
    'Large' => 'Besar'
]);
$productForm->addTextareaField('description', 'Deskripsi Singkat');

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Produk Coffee Shop</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; padding-top: 40px; }
        .container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 400px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; }
        input[type="text"], select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #5cb85c; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Produk Baru</h2>
        <?php
        // Tampilkan form yang sudah dibuat
        $productForm->render();
        ?>
    </div>
</body>
</html>