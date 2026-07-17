<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sekolah Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100">
<nav class="bg-blue-600 text-white shadow-lg">
    <div class="container mx-auto px-4 py-3">
        <div class="flex justify-between items-center">
            <div class="text-2xl font-bold">Sekolah Management</div>
            <div class="hidden md:flex space-x-6">
                <a href="../../" class="hover:text-blue-200">Home</a>
                <a href="../kelas/" class="hover:text-blue-200">Kelas</a>
                <a href="../siswa/" class="hover:text-blue-200">Siswa</a>
            </div>
            <div class="md:hidden">
                <button id="mobile-menu-button" class="focus:outline-none">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>
    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-blue-700 px-4 pb-4">
        <a href="../../index.php" class="block py-2 hover:text-blue-200">Dashboard</a>
        <a href="../pages/kelas/index.php" class="block py-2 hover:text-blue-200">Kelas</a>
        <a href="../pages/siswa/index.php" class="block py-2 hover:text-blue-200">Siswa</a>
    </div>
</nav>

<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800"><?php echo $pageTitle ?? 'Dashboard'; ?></h1>
        <?php if (isset($addButton)): ?>
            <a href="<?php echo $addButton['link']; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition duration-300">
                <i class="fas fa-plus mr-2"></i><?php echo $addButton['text']; ?>
            </a>
        <?php endif; ?>
    </div>