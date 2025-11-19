<?php
include 'koneksi.php'; // Hubungkan ke database

// Cek apakah ada data yang dikirimkan
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['aksi'])) {
    
    $aksi = $_POST['aksi'];

    if ($aksi == 'tambah') {
        // --- PROSES TAMBAH DATA ---
        
        // Ambil data dari form
        $Nama_Lengkap = mysqli_real_escape_string($koneksi, $_POST['Nama_Lengkap']);
        $Tahun_Lulus = mysqli_real_escape_string($koneksi, $_POST['Tahun_Lulus']);
        $Jurusan = mysqli_real_escape_string($koneksi, $_POST['Jurusan']);
        $Pekerjaan_Saat_Ini = mysqli_real_escape_string($koneksi, $_POST['Pekerjaan_Saat_Ini']);
        $Nomor_Telepon = mysqli_real_escape_string($koneksi, $_POST['Nomor_Telepon']);
        $Email = mysqli_real_escape_string($koneksi, $_POST['Email']);
        $Alamat = mysqli_real_escape_string($koneksi, $_POST['Alamat']);

        // Query INSERT
        $sql = "INSERT INTO alumni (Nama_Lengkap, Tahun_Lulus, Jurusan, Pekerjaan_Saat_Ini, Nomor_Telepon, Email, Alamat) 
                VALUES ('$Nama_Lengkap', '$Tahun_Lulus', '$Jurusan', '$Pekerjaan_Saat_Ini', '$Nomor_Telepon', '$Email', '$Alamat')";

        if (mysqli_query($koneksi, $sql)) {
            echo "<script>
                    alert('Data berhasil ditambahkan!');
                    window.location.href='index.php';
                  </script>";
            exit;
        } else {
            echo "<script>
                    alert('Error: " . mysqli_error($koneksi) . "');
                  </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Tambah Data Alumni</h1>
        <a href="index.php" class="btn-tambah" style="background-color: #6c757d;">KEMBALI</a>
    </div>

    <form method="POST" action="">
        <input type="hidden" name="aksi" value="tambah"> 

        <label for="Nama_Lengkap">Nama Alumni:</label>
        <input type="text" id="Nama_Lengkap" name="Nama_Lengkap" required>

        <label for="Tahun_Lulus">Tahun Lulus:</label>
        <input type="number" id="Tahun_Lulus" name="Tahun_Lulus" required min="1900" max="<?php echo date('Y'); ?>">
        
        <label for="Jurusan">Jurusan:</label>
        <select id="Jurusan" name="Jurusan" required>
            <option value="">-- Pilih Jurusan --</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="TJAT">TJAT</option>
            <option value="ANIMASI">ANIMASI</option>
        </select>
        
        <label for="Pekerjaan_Saat_Ini">Pekerjaan:</label>
        <input type="text" id="Pekerjaan_Saat_Ini" name="Pekerjaan_Saat_Ini">

        <label for="Nomor_Telepon">Nomor Telepon:</label>
        <input type="text" id="Nomor_Telepon" name="Nomor_Telepon">
        
        <label for="Email">Email:</label>
        <input type="email" id="Email" name="Email">

        <label for="Alamat">Alamat:</label>
        <textarea id="Alamat" name="Alamat" rows="4"></textarea>

        <button type="submit" class="btn-tambah" style="margin-top: 20px;">SIMPAN DATA</button>
    </form>
</div>

</body>
</html>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        padding: 20px;
    }
    
    .container {
        max-width: 800px;
        margin: 0 auto;
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #007bff;
    }
    
    .header h1 {
        color: #333;
        font-size: 24px;
    }
    
    .btn-tambah {
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        font-size: 14px;
        transition: background-color 0.3s;
        display: inline-block;
    }
    
    .btn-tambah:hover {
        background-color: #0056b3;
    }
    
    form {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 5px;
        background-color: #fafafa;
    }
    
    label {
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
        color: #333;
    }
    
    input[type="text"], 
    input[type="number"], 
    input[type="email"],
    select,
    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }
    
    input:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0,123,255,0.3);
    }
    
    select {
        cursor: pointer;
        background-color: white;
    }
    
    textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    button[type="submit"] {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        font-weight: bold;
    }
    
    button[type="submit"]:hover {
        background-color: #0056b3;
    }
</style>