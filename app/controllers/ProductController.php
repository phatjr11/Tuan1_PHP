<?php
require_once 'app/models/ProductModel.php';
class ProductController
{
private $products = [];


public function __construct()
{
// Giả sử chúng ta lưu trữ sản phẩm trong session để giữ lại khi làm mới trang
session_start();
if (isset($_SESSION['products'])) {
$this->products = $_SESSION['products'];
}
}
public function index()
{
$this->list();
}
public function list()
{
// Hiển thị danh sách sản phẩm
$products = $this->products;
include 'app/views/product/list.php';
}
    public function add()
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];

            // Kiểm tra tên sản phẩm
            if (empty($name)) {
                $errors[] = 'Tên sản phẩm là bắt buộc.';
            } elseif (strlen($name) < 10 || strlen($name) > 100) {
                $errors[] = 'Tên sản phẩm phải có từ 10 đến 100 ký tự.';
            }

            // Kiểm tra giá
            if (!is_numeric($price) || $price <= 0) {
                $errors[] = 'Giá phải là một số dương lớn hơn 0.';
            }

            // Xử lý upload ảnh
            $imagePath = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $targetDir = "public/images/";
                // Tạo tên file duy nhất để tránh trùng lặp
                $fileName = time() . '_' . basename($_FILES["image"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

                // Cho phép các định dạng ảnh nhất định
                $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
                if (in_array(strtolower($fileType), $allowTypes)) {
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                        $imagePath = $targetFilePath;
                    } else {
                        $errors[] = 'Lỗi khi upload ảnh.';
                    }
                } else {
                    $errors[] = 'Chỉ cho phép upload các file JPG, JPEG, PNG, GIF.';
                }
            }

            if (empty($errors)) {
                $id = count($this->products) + 1;
                // Khởi tạo ProductModel với thông tin ảnh
                $product = new ProductModel($id, $name, $description, $price, $imagePath);
                $this->products[] = $product;

                $_SESSION['products'] = $this->products;
                header('Location: ' . BASE_URL . '/Product/list');
                exit();
            }
        }
        include 'app/views/product/add.php';
    }

    public function edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            foreach ($this->products as $key => $product) {
                if ($product->getID() == $id) {
                    $this->products[$key]->setName($_POST['name']);
                    $this->products[$key]->setDescription($_POST['description']);
                    $this->products[$key]->setPrice($_POST['price']);

                    // Xử lý upload ảnh mới
                    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                        $targetDir = "public/images/";
                        $fileName = time() . '_' . basename($_FILES["image"]["name"]);
                        $targetFilePath = $targetDir . $fileName;
                        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
                        
                        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
                        if (in_array(strtolower($fileType), $allowTypes)) {
                            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                                $this->products[$key]->setImage($targetFilePath);
                            }
                        }
                    }

                    break;
                }
            }
            $_SESSION['products'] = $this->products;
            header('Location: ' . BASE_URL . '/Product/list');
            exit();
        }

        foreach ($this->products as $product) {
            if ($product->getID() == $id) {
                include 'app/views/product/edit.php';
                return;
            }
        }
        die('Product not found');
    }

    public function delete($id)
    {
        foreach ($this->products as $key => $product) {
            if ($product->getID() == $id) {
                unset($this->products[$key]);
                break;
            }
        }
        $this->products = array_values($this->products);
        $_SESSION['products'] = $this->products;
        header('Location: ' . BASE_URL . '/Product/list');
        exit();
    }
}
?>