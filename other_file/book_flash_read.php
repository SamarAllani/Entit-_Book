<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$bookFlash = null;
$bookFlashType = null;
if (!empty($_SESSION['book_flash_msg'])) {
    $bookFlash = $_SESSION['book_flash_msg'];
    $bookFlashType = $_SESSION['book_flash_type'] ?? 'ok';
    unset($_SESSION['book_flash_msg'], $_SESSION['book_flash_type']);
}
