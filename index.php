<?php
// index.php - Halaman Beranda Sistem Informasi Kelas XI PPLG 3
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XI PPLG 3 - Sistem Informasi Kelas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-icon">🏫</div>
            <h1>XI PPLG 3</h1>
            <p>Sistem Informasi Kelas - Data Anggota dari Backend API</p>
        </div>

        <!-- Navbar -->
        <div class="navbar">
            <a href="#" class="active">🏠 Beranda</a>
            <a href="#" onclick="cekDataSiswa()">📋 Data Siswa</a>
            <a href="#">📊 Statistik</a>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="welcome-section">
                <h2>Selamat Datang di Sistem Informasi Kelas</h2>
                <p>Data anggota kelas XI PPLG 3 diambil langsung dari Backend API.</p>
            </div>

            <!-- Tombol Cek Data Siswa dengan JARAK -->
            <div class="button-container">
                <button class="btn-cek" onclick="cekDataSiswa()">
                    <span class="btn-icon">🔍</span> Cek Data Siswa
                </button>
            </div>

            <!-- Loading Indicator -->
            <div id="loading" class="loading" style="display: none;">
                <div class="spinner"></div>
                <p>Mengambil data dari server...</p>
            </div>

            <!-- Status Message -->
            <div id="statusMessage"></div>

            <!-- Tabel Data -->
            <div id="tableData" class="table-container" style="display: none;"></div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; 2024 XI PPLG 3. System powered by PHP API & Database MySQL</p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>