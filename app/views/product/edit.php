<?php $pageTitle = 'Sửa sản phẩm'; include 'app/views/header.php'; ?>

<div class="form-container">
    <div class="text-center mb-4">
        <h1 class="page-title" style="font-size: 1.5rem;">Chỉnh sửa sản phẩm</h1>
        <p class="text-muted">ID: <?php echo $product->getID(); ?></p>
    </div>

    <form method="POST" action="<?php echo BASE_URL; ?>/Product/edit/<?php echo $product->getID(); ?>" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Tên sản phẩm *</label>
            <input type="text" id="name" name="name" class="form-control" 
                   value="<?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="price">Giá bán (VNĐ) *</label>
            <input type="number" id="price" name="price" step="1000" class="form-control" 
                   value="<?php echo htmlspecialchars($product->getPrice(), ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="image">Hình ảnh</label>
            <?php 
                $currentImage = $product->getImage();
                if (!empty($currentImage) && file_exists($currentImage)): 
            ?>
                <div style="margin-bottom: 0.5rem;">
                    <img src="<?php echo BASE_URL . '/' . $currentImage; ?>" alt="Current Image" 
                         style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px; border: 1px solid #e2e8f0;">
                    <p style="font-size: 0.8rem; color: var(--text-muted);">Ảnh hiện tại</p>
                </div>
            <?php endif; ?>
            
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Upload ảnh mới để thay thế (để trống nếu giữ nguyên)</small>
        </div>

        <div class="form-group">
            <label for="description">Mô tả chi tiết *</label>
            <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 2rem;">
            <a href="<?php echo BASE_URL; ?>/Product/list" class="btn" style="background-color: #f1f5f9; color: var(--text-main); width: 100%; text-align: center;">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Lưu thay đổi</button>
        </div>
    </form>
</div>

<?php include 'app/views/footer.php'; ?>