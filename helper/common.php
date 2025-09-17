<?php
/**
 * File: common.php
 * Mục đích: Cung cấp các hàm tiện ích dùng chung cho toàn bộ ứng dụng
 * 
 * File này chứa:
 * - Các hàm render view và layout
 * - Các tiện ích xử lý dữ liệu
 * - Các hằng số và cấu hình chung
 */

/**
 * Hàm render view với layout
 * Hỗ trợ template system đơn giản với khả năng:
 * - Truyền dữ liệu vào view
 * - Tách biệt content và layout
 * - Sử dụng output buffering để capture nội dung
 *
 * @param string $view Đường dẫn tới file view (từ thư mục views)
 * @param array $data Dữ liệu truyền vào view
 * @param string $layout Layout sẽ được sử dụng
 * 
 * Cách hoạt động:
 * 1. Extract data thành các biến có thể sử dụng trong view
 * 2. Capture nội dung của view vào biến $content
 * 3. Load layout và truyền $content vào
 */
if (!function_exists('view')) {
    function view(
        $view = 'admin/dashboard.php',
        $data = [],
        $layout = 'admin/layout.php'
    ) {
        // Extract data array thành các biến riêng lẻ
        // VD: $data['user'] -> $user
        if (!empty($data)) {
            extract($data);
        }

        $pathView = './views/';
        
        // Capture nội dung của view sử dụng output buffering
        ob_start();
        require $pathView . $view;
        $content = ob_get_clean();

        // Load layout và truyền $content vào
        // Layout sẽ sử dụng biến $content để render nội dung
        require $pathView . $layout;
    }
}
