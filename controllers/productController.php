<?php
/**
 * File: productController.php
 * Mục đích: Quản lý tất cả các chức năng liên quan đến sản phẩm
 * 
 * Controller này xử lý:
 * - CRUD operations cho sản phẩm
 * - Upload và quản lý hình ảnh sản phẩm
 * - Liên kết sản phẩm với danh mục
 * - Hiển thị danh sách và chi tiết sản phẩm
 */

require_once "models/product.php";
require_once "models/category.php";

/**
 * Class ProductController
 * Điều khiển luồng quản lý sản phẩm trong ứng dụng
 */
class ProductController {
    /** @var Product Đối tượng model product để tương tác với database */
    private $productModel;
    
    /** @var Category Đối tượng model category để lấy thông tin danh mục */
    private $categoryModel;

    /**
     * Khởi tạo controller với các dependency cần thiết
     * - Khởi tạo product model để thao tác với bảng products
     * - Khởi tạo category model để lấy thông tin danh mục
     */
    public function __construct() {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    /**
     * Hiển thị danh sách tất cả sản phẩm
     * - Lấy danh sách sản phẩm từ database
     * - Render view hiển thị danh sách
     */
    public function index() {
        $products = $this->productModel->getAll();
        include "views/products/index.php";
    }

    /**
     * Xử lý thêm mới sản phẩm
     * GET: Hiển thị form thêm sản phẩm
     * POST: Xử lý dữ liệu form và lưu sản phẩm mới
     * - Upload ảnh sản phẩm
     * - Validate dữ liệu đầu vào
     * - Lưu thông tin vào database
     */
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            // Lấy danh sách danh mục để hiển thị trong form
            $categories = $this->categoryModel->getAll();
            include "views/products/create.php";
        } else {
            // Xử lý upload ảnh sản phẩm
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "public/uploads/products/";
                // Tạo thư mục upload nếu chưa tồn tại
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $image = time() . '_' . basename($_FILES["image"]["name"]);
                move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
            }

            // Thêm sản phẩm mới
            $name = $_POST['name'];
            $category_id = $_POST['category_id'];
            $price = $_POST['price'];
            $description = $_POST['description'];

            if ($this->productModel->create($name, $category_id, $price, $description, $image)) {
                header('Location: ' . BASE_URL . '/admin.php?page=products&action=index');
            } else {
                header('Location: ' . BASE_URL . '/admin.php?page=products&action=create');
            }
            exit;
        }
    }

    // Hiển thị form sửa sản phẩm
    public function edit() {
        $id = $_GET['id'] ?? 0;
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            $product = $this->productModel->getById($id);
            $categories = $this->categoryModel->getAll();
            include "views/products/edit.php";
        } else {
            // Xử lý upload ảnh mới (nếu có)
            $image = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "public/uploads/products/";
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $image = time() . '_' . basename($_FILES["image"]["name"]);
                move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
            }

            // Cập nhật sản phẩm
            $name = $_POST['name'];
            $category_id = $_POST['category_id'];
            $price = $_POST['price'];
            $description = $_POST['description'];

            if ($this->productModel->update($id, $name, $category_id, $price, $description, $image)) {
                header('Location: ' . BASE_URL . '/admin.php?page=products&action=index');
            } else {
                header('Location: ' . BASE_URL . '/admin.php?page=products&action=edit&id=' . $id);
            }
            exit;
        }
    }

    // Xóa sản phẩm
    public function delete() {
        $id = $_GET['id'] ?? 0;
        if ($this->productModel->delete($id)) {
            header('Location: ' . BASE_URL . '/admin.php?page=products&action=index');
        }
        exit;
    }
}
