<?php
session_start();
require_once '../utils/helper.php';
require_once '../config/database.php';
require_once '../models/Produk.php';
checkLogin();

$database = new Database();
$db = $database->getConnection();
$produkModel = new Produk($db);
$stmt = $produkModel->readAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Produk</title>
    <script src="[https://cdn.tailwindcss.com](https://cdn.tailwindcss.com)"></script>
    <script src="[https://unpkg.com/@phosphor-icons/web](https://unpkg.com/@phosphor-icons/web)"></script>
    <link href="[https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap)" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen">
    
    <!-- Navbar (Sama seperti Dashboard) -->
    <nav class="bg-white shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-20 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white p-2 rounded-lg"><i class="ph ph-storefront text-xl"></i></div>
                    <span class="text-xl font-bold text-slate-800">KASIRKU</span>
                </div>
                <div class="hidden md:flex space-x-1">
                    <a href="dashboard.php" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2"><i class="ph ph-squares-four"></i> Dashboard</a>
                    <a href="transaksi.php" class="text-slate-600 hover:bg-slate-50 hover:text-slate-900 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2"><i class="ph ph-shopping-cart"></i> Transaksi</a>
                    <a href="produk.php" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2"><i class="ph ph-package"></i> Produk</a>
                </div>
            </div>
            <a href="../controllers/AuthController.php?action=logout" class="text-slate-400 hover:text-red-500"><i class="ph ph-sign-out text-2xl"></i></a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        
        <!-- Header Section -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Daftar Produk</h2>
                <p class="text-slate-500 text-sm">Kelola inventaris barang dagangan.</p>
            </div>
        </div>

        <!-- Form Tambah Produk -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mb-8">
            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="ph ph-plus-circle text-blue-600"></i> Tambah Produk Baru
            </h3>
            <form action="../controllers/ProdukController.php" method="POST">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kode</label>
                        <input type="text" name="kode_produk" placeholder="P001" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Produk</label>
                        <input type="text" name="nama_produk" placeholder="Contoh: Kopi Susu" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kategori</label>
                        <select name="kategori_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="1">Makanan</option>
                            <option value="2">Minuman</option>
                            <option value="3">Snack</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" placeholder="0" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Stok</label>
                        <input type="number" name="stok" placeholder="0" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                    <div class="md:col-span-1 flex items-end">
                        <button type="submit" name="simpan_produk" class="w-full bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition shadow-md shadow-blue-200">
                            <i class="ph ph-check"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabel Produk -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-semibold">
                            <th class="px-6 py-4">Kode</th>
                            <th class="px-6 py-4">Nama Produk</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4">Stok</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 text-slate-500 font-mono text-sm"><?= $row['kode_produk'] ?></td>
                            <td class="px-6 py-4 font-semibold text-slate-800"><?= $row['nama_produk'] ?></td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs font-bold border border-blue-100">
                                    <?= $row['nama_kategori'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td class="px-6 py-4">
                                <span class="<?= $row['stok'] < 10 ? 'text-red-500 font-bold' : 'text-slate-600' ?>">
                                    <?= $row['stok'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="../controllers/ProdukController.php?action=delete&id=<?= $row['id'] ?>" class="text-slate-400 hover:text-red-600 transition-colors" onclick="return confirm('Hapus produk ini?')">
                                    <i class="ph ph-trash text-lg"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
