<?php
session_start();
include_once '../config/database.php';
include_once '../models/Produk.php';
include_once '../utils/helper.php';

$database = new Database();
$db = $database->getConnection();
$produk = new Produk($db);

if (isset($_POST['simpan_produk'])) {
    $data = [
        'kode' => $_POST['kode_produk'],
        'nama' => $_POST['nama_produk'],
        'kategori' => $_POST['kategori_id'],
        'harga' => $_POST['harga'],
        'stok' => $_POST['stok']
    ];

    if ($produk->create($data)) {
        redirect('produk.php?success=Produk berhasil ditambahkan');
    } else {
        redirect('produk.php?error=Gagal menambah produk');
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    if ($produk->delete($id)) {
        redirect('produk.php?success=Produk dihapus');
    } else {
        redirect('produk.php?error=Gagal menghapus');
    }
}
?>
