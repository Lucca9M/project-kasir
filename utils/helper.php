<?php
// Ganti sesuai folder project kamu di htdocs
define('BASE_URL', 'http://localhost/project-kasir/public/');

function base_url($path = '') {
    return BASE_URL . $path;
}

function redirect($path) {
    header("Location: " . base_url($path));
    exit;
}

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        redirect('index.php');
    }
}
?>