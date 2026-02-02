<?php $pageTitle = 'Thêm sản phẩm'; include 'app/views/header.php'; ?>

<div class="form-container">
    <div class="text-center mb-4">
        <h1 class="page-title" style="font-size: 1.5rem;">Thêm sản phẩm mới</h1>
        <p class="text-muted">Nhập thông tin chi tiết về sản phẩm</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div style="background-color: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
            <ul style="padding-left: 1.5rem; list-style-type: disc;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo BASE_URL; ?>/Product/add" enctype="multipart/form-data" onsubmit="return validateForm();">
        <div class="form-group">
            <label for="name">Tên sản phẩm *</label>
            <input type="text" id="name" name="name" class="form-control" required placeholder="Nhập tên sản phẩm...">
        </div>

        <div class="form-group">
            <label for="price">Giá bán (VNĐ) *</label>
            <input type="number" id="price" name="price" step="1000" class="form-control" required placeholder="0">
        </div>

        <div class="form-group">
            <label for="image">Hình ảnh</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Chấp nhận: JPG, JPEG, PNG, GIF</small>
        </div>

        <div class="form-group">
            <label for="description">Mô tả chi tiết *</label>
            <textarea id="description" name="description" class="form-control" required placeholder="Mô tả về sản phẩm..."></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 2rem;">
            <a href="<?php echo BASE_URL; ?>/Product/list" class="btn" style="background-color: #f1f5f9; color: var(--text-main); width: 100%; text-align: center;">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Lưu sản phẩm</button>
        </div>
    </form>
</div>

<script>
function validateForm() {
    let name = document.getElementById('name').value;
    let price = document.getElementById('price').value;
    let errors = [];
    
    if (name.length < 10 || name.length > 100) {
        errors.push('Tên sản phẩm phải có từ 10 đến 100 ký tự.');
    }
    
    if (price <= 0 || isNaN(price)) {
        errors.push('Giá phải là một số dương lớn hơn 0.');
    }
    
    if (errors.length > 0) {
        alert(errors.join('\n'));
        return false;
    }
    return true;
}
</script>

<?php include 'app/views/footer.php'; ?>