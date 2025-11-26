<?php
session_start();
include_once '../config/database.php';
include_once '../models/User.php';
include_once '../utils/helper.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $loggedInUser = $user->login($username, $password);

    if ($loggedInUser) {
        $_SESSION['user_id'] = $loggedInUser['id'];
        $_SESSION['nama'] = $loggedInUser['nama'];
        $_SESSION['role'] = $loggedInUser['role'];
        redirect('dashboard.php');
    } else {
        header("Location: ../public/index.php?error=Login Gagal");
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    redirect('index.php');
}
?>