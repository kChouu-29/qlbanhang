<?php
/**
 * File: config.php
 * Mục đích: File cấu hình chính của ứng dụng
 * 
 * File này định nghĩa:
 * - Các hằng số cơ bản của ứng dụng
 * - Thông tin kết nối database
 * - Cấu hình môi trường phát triển
 * - Các include file quan trọng
 */

// Cấu hình cơ bản cho website
define('BASE_URL', '/qlbanhang');     // URL cơ sở của website
define('SITE_NAME', 'TV Store - Cửa hàng bán tivi');  // Tên website

/**
 * Cấu hình kết nối Database MySQL
 * - DB_HOST: địa chỉ máy chủ database (localhost cho môi trường phát triển)
 * - DB_NAME: tên database
 * - DB_USER: tên đăng nhập
 * - DB_PASS: mật khẩu đăng nhập
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'qlbanhang');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Cấu hình môi trường phát triển
 * - Hiển thị tất cả các lỗi (E_ALL)
 * - Cho phép hiển thị lỗi trên trình duyệt
 * Lưu ý: Nên tắt trong môi trường production
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once 'config/database.php';
