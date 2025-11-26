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
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Kasir</title>
    <script src="[https://cdn.tailwindcss.com](https://cdn.tailwindcss.com)"></script>
    <script src="[https://unpkg.com/@phosphor-icons/web](https://unpkg.com/@phosphor-icons/web)"></script>
    <link href="[https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap)" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Hide scrollbar for cleaner look */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-100 h-screen flex flex-col overflow-hidden">
    
    <!-- Navbar POS -->
    <nav class="bg-white shadow-sm z-20 h-16 flex-shrink-0 border-b border-slate-200">
        <div class="max-w-full mx-auto px-4 h-full flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="flex items-center gap-2 text-blue-600">
                    <i class="ph ph-storefront text-2xl"></i>
                    <span class="font-bold text-lg tracking-tight">KASIRKU POS</span>
                </div>
                <div class="hidden md:flex space-x-1 border-l border-slate-200 pl-6">
                    <a href="dashboard.php" class="text-slate-500 hover:text-blue-600 px-3 py-1 rounded-md text-sm font-medium transition-colors">Dashboard</a>
                    <a href="produk.php" class="text-slate-500 hover:text-blue-600 px-3 py-1 rounded-md text-sm font-medium transition-colors">Produk</a>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold text-slate-700">Kasir: <?= $_SESSION['nama'] ?></p>
                    <p class="text-[10px] text-slate-400"><?= date('d M Y') ?></p>
                </div>
                <div class="h-8 w-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-xs">
                    <?= substr($_SESSION['nama'], 0, 1) ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex flex-1 overflow-hidden">
        
        <!-- Area Produk (Kiri) -->
        <div class="flex-1 flex flex-col min-w-0 bg-slate-50">
            <!-- Search Bar -->
            <div class="p-4 border-b border-slate-200 bg-white sticky top-0 z-10">
                <div class="relative max-w-md">
                    <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" id="searchProd" placeholder="Cari produk..." class="w-full pl-10 pr-4 py-2 bg-slate-100 border-none rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all text-sm">
                </div>
            </div>

            <!-- Grid Produk -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4" id="productGrid">
                    <?php foreach ($products as $prod): ?>
                    <div onclick="addToCart(<?= htmlspecialchars(json_encode($prod)) ?>)" 
                         class="product-card group bg-white p-3 rounded-2xl shadow-sm hover:shadow-lg transition-all cursor-pointer border border-transparent hover:border-blue-400 relative overflow-hidden flex flex-col h-full"
                         data-name="<?= strtolower($prod['nama_produk']) ?>">
                        
                        <div class="aspect-square bg-slate-100 rounded-xl mb-3 flex items-center justify-center text-slate-300 group-hover:bg-blue-50 group-hover:text-blue-400 transition-colors relative">
                            <i class="ph ph-package text-4xl"></i>
                            <?php if($prod['stok'] <= 0): ?>
                                <div class="absolute inset-0 bg-slate-900/50 flex items-center justify-center rounded-xl backdrop-blur-[1px]">
                                    <span class="text-white font-bold text-xs bg-red-500 px-2 py-1 rounded">Habis</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mt-auto">
                            <h3 class="font-bold text-slate-700 text-sm leading-tight mb-1 truncate"><?= $prod['nama_produk'] ?></h3>
                            <div class="flex justify-between items-center">
                                <p class="text-blue-600 font-bold text-sm">Rp <?= number_format($prod['harga'], 0, ',', '.') ?></p>
                                <span class="text-[10px] text-slate-400">Stok: <?= $prod['stok'] ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Area Keranjang (Kanan) -->
        <div class="w-96 bg-white shadow-2xl flex flex-col border-l border-slate-200 relative z-20">
            <div class="p-5 border-b border-slate-100 bg-white">
                <h2 class="font-bold text-lg text-slate-800 flex items-center gap-2">
                    <i class="ph ph-receipt text-blue-600"></i> Keranjang
                </h2>
                <p class="text-xs text-slate-400 mt-1">Order #<?= rand(1000, 9999) ?></p>
            </div>
            
            <div id="cart-items" class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50/50">
                <!-- Item keranjang akan muncul di sini via JS -->
                <div class="h-full flex flex-col items-center justify-center text-slate-400 opacity-60" id="empty-cart-msg">
                    <i class="ph ph-shopping-basket text-4xl mb-2"></i>
                    <p class="text-sm">Belum ada item</p>
                </div>
            </div>

            <!-- Footer Keranjang -->
            <div class="p-5 bg-white border-t border-slate-100 shadow-[0_-5px_15px_rgba(0,0,0,0.02)]">
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm text-slate-500">
                        <span>Subtotal</span>
                        <span id="subtotal-display" class="font-medium">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm text-slate-500">
                        <span>Pajak (0%)</span>
                        <span>Rp 0</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold text-slate-800 pt-2 border-t border-dashed border-slate-200">
                        <span>Total</span>
                        <span id="total-display" class="text-blue-600">Rp 0</span>
                    </div>
                </div>
                
                <button onclick="checkout()" id="btn-pay" disabled class="w-full bg-blue-600 disabled:bg-slate-300 disabled:cursor-not-allowed text-white py-3.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 flex items-center justify-center gap-2 group">
                    <i class="ph ph-credit-card text-lg group-hover:scale-110 transition-transform"></i> Bayar Sekarang
                </button>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        // Simple Search Filter
        document.getElementById('searchProd').addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                const name = card.getAttribute('data-name');
                card.style.display = name.includes(term) ? 'flex' : 'none';
            });
        });

        function addToCart(product) {
            if(product.stok <= 0) return alert('Stok produk habis!');

            const existing = cart.find(item => item.id === product.id);
            if (existing) {
                if(existing.qty < product.stok) {
                    existing.qty++;
                } else {
                    return alert('Stok maksimal tercapai!');
                }
            } else {
                cart.push({ ...product, qty: 1 });
            }
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            const emptyMsg = document.getElementById('empty-cart-msg');
            const subtotalDisplay = document.getElementById('subtotal-display');
            const totalDisplay = document.getElementById('total-display');
            const btnPay = document.getElementById('btn-pay');
            
            container.innerHTML = '';
            let total = 0;

            if (cart.length === 0) {
                container.appendChild(emptyMsg);
                btnPay.disabled = true;
                subtotalDisplay.textContent = 'Rp 0';
                totalDisplay.textContent = 'Rp 0';
                return;
            }

            btnPay.disabled = false;

            cart.forEach((item, index) => {
                const itemTotal = item.harga * item.qty;
                total += itemTotal;

                const div = document.createElement('div');
                div.className = 'bg-white p-3 rounded-xl border border-slate-200 shadow-sm flex flex-col gap-2 relative group';
                div.innerHTML = `
                    <div class="flex justify-between items-start">
                        <div class="pr-6">
                            <h4 class="font-bold text-slate-700 text-sm leading-tight">${item.nama_produk}</h4>
                            <div class="text-[11px] text-slate-500 mt-1">
                                Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}
                            </div>
                        </div>
                        <button onclick="removeFromCart(${index})" class="text-slate-300 hover:text-red-500 p-1 absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="ph ph-trash text-lg"></i>
                        </button>
                    </div>
                    <div class="flex justify-between items-center bg-slate-50 p-1 rounded-lg">
                        <div class="flex items-center gap-3">
                            <button onclick="updateQty(${index}, -1)" class="w-6 h-6 rounded bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-100">-</button>
                            <span class="text-xs font-bold w-4 text-center">${item.qty}</span>
                            <button onclick="updateQty(${index}, 1)" class="w-6 h-6 rounded bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-100">+</button>
                        </div>
                        <div class="font-bold text-sm text-blue-600">Rp ${new Intl.NumberFormat('id-ID').format(itemTotal)}</div>
                    </div>
                `;
                container.appendChild(div);
            });

            const fmtTotal = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
            subtotalDisplay.textContent = fmtTotal;
            totalDisplay.textContent = fmtTotal;
        }

        function updateQty(index, delta) {
            const item = cart[index];
            const newQty = item.qty + delta;
            
            if (newQty <= 0) {
                removeFromCart(index);
                return;
            }
            
            if (newQty > item.stok) {
                return alert('Stok tidak mencukupi');
            }

            item.qty = newQty;
            renderCart();
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            renderCart();
        }

        async function checkout() {
            if (!confirm('Proses pembayaran?')) return;

            const total = cart.reduce((acc, item) => acc + (item.harga * item.qty), 0);
            const items = cart.map(item => ({
                id: item.id,
                qty: item.qty,
                subtotal: item.harga * item.qty
            }));

            // Animasi Loading Button
            const btn = document.getElementById('btn-pay');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="ph ph-spinner animate-spin text-lg"></i> Memproses...';
            btn.disabled = true;

            try {
                const response = await fetch('../controllers/TransaksiController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'checkout',
                        total: total,
                        items: items
                    })
                });
                
                const result = await response.json();
                
                if (result.status) {
                    alert('✅ Transaksi Berhasil!\nNo: ' + result.no_transaksi);
                    cart = [];
                    renderCart();
                    window.location.reload(); 
                } else {
                    alert('❌ Gagal: ' + result.message);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                console.error(error);
                alert('Terjadi kesalahan sistem');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>
