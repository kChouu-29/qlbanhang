<?php
/**
 * File: database.php
 * Mục đích: Quản lý kết nối và tương tác với cơ sở dữ liệu MySQL
 * 
 * File này chứa các cấu hình và phương thức cần thiết để:
 * - Thiết lập kết nối với cơ sở dữ liệu MySQL
 * - Cung cấp interface thống nhất cho các thao tác với DB
 * - Xử lý lỗi và ngoại lệ liên quan đến DB
 */

// Load các hằng số cấu hình từ file config.php chính
require_once __DIR__ . '/../config.php';

/**
 * Class Database
 * Class chính để quản lý kết nối và tương tác với cơ sở dữ liệu
 */
class Database
{
    /**
     * Phương thức tạo kết nối PDO đến MySQL database
     * @return PDO đối tượng kết nối database
     * @throws PDOException nếu kết nối thất bại
     */
    public static function connect()
    {
        // Lấy thông tin kết nối từ các hằng số được định nghĩa trong config.php
        $host = DB_HOST;    // Địa chỉ host database
        $dbname = DB_NAME;  // Tên database
        $user = DB_USER;    // Username để kết nối
        $pass = DB_PASS;    // Password để kết nối

        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

            // Cấu hình để PDO báo lỗi (nếu có)
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Cấu hình dữ liệu mảng trả về dạng gọn gàng (associative array)
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // Trả về đối tượng PDO
            return $pdo;
        } catch (PDOException $e) {
            // Hiển thị thông báo lỗi
            throw new Exception("❌ Lỗi kết nối DB: " . $e->getMessage());
        }
    }
}

//Kiểm tra kết nối thành công hay không
//$database = Database::connect();
