<?php
session_start();
require_once '../utils/helper.php';
checkLogin(); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="[https://cdn.tailwindcss.com](https://cdn.tailwindcss.com)"></script>
    <script src="[https://unpkg.com/@phosphor-icons/web](https://unpkg.com/@phosphor-icons/web)"></script>
    <link href="[https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap)" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-2">
                        <div class="bg-blue-600 text-white p-2 rounded-lg">
                            <i class="ph ph-storefront text-xl"></i>
                        </div>
                        <span class="text-xl font-bold text-slate-800 tracking-tight">KASIRKU</span>
                    </div>
                    <div class="hidden md:flex space-x-1">
                        <a href="dashboard.php" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2">
                            <i class="ph ph-squares-four"></i> Dashboard
                        </a>
                        <a href="transaksi.php" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                            <i class="ph ph-shopping-cart"></i> Transaksi
                        </a>
                        <a href="produk.php" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                            <i class="ph ph-package"></i> Produk
                        </a>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-800"><?= $_SESSION['nama'] ?></p>
                        <p class="text-xs text-slate-500 capitalize"><?= $_SESSION['role'] ?></p>
                    </div>
                    <div class="h-10 w-10 bg-slate-200 rounded-full flex items-center justify-center text-slate-500">
                        <i class="ph ph-user text-xl"></i>
                    </div>
                    <a href="../controllers/AuthController.php?action=logout" class="text-slate-400 hover:text-red-500 transition-colors" title="Logout">
                        <i class="ph ph-sign-out text-2xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800">Dashboard Overview</h1>
            <p class="text-slate-500">Ringkasan aktivitas penjualan hari ini.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center space-x-4">
                <div class="p-4 rounded-xl bg-blue-100 text-blue-600">
                    <i class="ph ph-currency-dollar text-2xl"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500 font-medium">Total Penjualan</p>
                    <h3 class="text-2xl font-bold text-slate-800">Rp 1.250.000</h3>
                </div>
            </div>
            
            <!-- Card 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center space-x-4">
                <div class="p-4 rounded-xl bg-emerald-100 text-emerald-600">
                    <i class="ph ph-receipt text-2xl"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500 font-medium">Transaksi Hari Ini</p>
                    <h3 class="text-2xl font-bold text-slate-800">24 Pesanan</h3>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center space-x-4">
                <div class="p-4 rounded-xl bg-purple-100 text-purple-600">
                    <i class="ph ph-package text-2xl"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500 font-medium">Total Produk</p>
                    <h3 class="text-2xl font-bold text-slate-800">140 Item</h3>
                </div>
            </div>
        </div>
        
        <!-- Welcome Banner -->
        <div class="mt-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-8 text-white shadow-lg relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-2xl font-bold mb-2">Siap untuk berjualan hari ini?</h2>
                <p class="text-blue-100 mb-6 max-w-xl">Kelola produk dan transaksi dengan mudah. Gunakan menu di atas untuk mulai melakukan transaksi kasir.</p>
                <a href="transaksi.php" class="bg-white text-blue-600 px-6 py-3 rounded-xl font-bold shadow-md hover:bg-blue-50 transition-colors inline-flex items-center gap-2">
                    <i class="ph ph-shopping-cart-simple"></i> Buka Kasir
                </a>
            </div>
            <i class="ph ph-shopping-bag absolute right-0 bottom-0 text-9xl text-white opacity-10 transform translate-x-10 translate-y-10"></i>
        </div>
    </div>

</body>
</html>
