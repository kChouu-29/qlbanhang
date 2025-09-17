<?php
/**
 * File: auth.php
 * Mục đích: Cung cấp các hàm tiện ích cho xác thực và phân quyền người dùng
 * 
 * File này chứa các hàm:
 * - Kiểm tra trạng thái đăng nhập
 * - Kiểm tra vai trò người dùng
 * - Quản lý thông tin người dùng trong session
 * - Các tiện ích liên quan đến bảo mật
 */

/**
 * Kiểm tra trạng thái đăng nhập của người dùng
 * Xác minh session có tồn tại và có user_id hợp lệ
 * 
 * @return bool true nếu đã đăng nhập, false nếu chưa
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'];
}

/**
 * Kiểm tra người dùng có vai trò admin hay không
 * - Yêu cầu người dùng đã đăng nhập
 * - Kiểm tra role trong session
 * 
 * @return bool true nếu là admin, false nếu không phải
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION['user_role'] === 'admin';
}

/**
 * Kiểm tra người dùng có vai trò customer hay không
 * - Yêu cầu người dùng đã đăng nhập
 * - Kiểm tra role trong session
 * 
 * @return bool true nếu là customer, false nếu không phải
 */
function isCustomer() {
    return isLoggedIn() && $_SESSION['user_role'] === 'customer';
}

/**
 * Lấy thông tin người dùng hiện tại từ session
 * - Trả về null nếu chưa đăng nhập
 * - Chỉ lấy các thông tin cơ bản, không nhạy cảm
 * 
 * @return array|null Mảng thông tin người dùng hoặc null
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? '',
        'role' => $_SESSION['user_role'] ?? ''
    ];
}

// Chuyển hướng nếu không có quyền
function requireAdmin($redirectUrl = '/qlbanhang/frontend.php') {
    if (!isAdmin()) {
        $_SESSION['error'] = 'Bạn không có quyền truy cập!';
        header("Location: $redirectUrl");
        exit;
    }
}

// Chuyển hướng nếu chưa đăng nhập
function requireLogin($redirectUrl = '/qlbanhang/frontend.php?action=login') {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Vui lòng đăng nhập!';
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header("Location: $redirectUrl");
        exit;
    }
}
?>