<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require file Common
require_once './commons/env.php'; // Khai báo biến môi trường
require_once './commons/function.php'; // Hàm hỗ trợ

// Require toàn bộ file Controllers
require_once './controllers/ProductController.php';

// Require toàn bộ file Models
require_once './models/ProductModel.php';

// Route
$act = $_GET['act'] ?? '/';
$controller = new ProductController();

match ($act) {
    '/' => $controller->Home(),
    'charts' => $controller->Charts(),
    'song-detail' => $controller->SongDetail(),
    'vote' => $controller->Vote(),
    'review-save' => $controller->SaveReview(),
    'artists' => $controller->Artists(),
    'artist-detail' => $controller->ArtistDetail(),
    'search' => $controller->Search(),
    'login' => $controller->Login(),
    'register' => $controller->Register(),
    'logout' => $controller->Logout(),
    'admin' => $controller->Admin(),
    'admin-save' => $controller->AdminSave(),
    'admin-import' => $controller->AdminImport(),
    'admin-soft-delete' => $controller->AdminSoftDelete(),
    'admin-restore' => $controller->AdminRestore(),
    default => $controller->Home(),
};