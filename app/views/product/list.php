<?php $pageTitle = 'Danh sách sản phẩm'; include 'app/views/header.php'; ?>

<div class="hero-section text-center">
    <h1 class="page-title">Khám phá công nghệ tương lai</h1>
    <p class="text-muted" style="font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
        Chào mừng bạn! Rất vui được đón tiếp bạn.
    </p>
</div>

<?php if (empty($products)): ?>
    <div class="text-center glass-panel" style="padding: 4rem; border-radius: var(--radius-lg); margin-top: 2rem;">
        <h2 style="margin-bottom: 1rem; color: var(--text-main);">Chưa có sản phẩm nào</h2>
        <p class="text-muted mb-4">Hãy bắt đầu bằng cách thêm sản phẩm mới vào hệ thống.</p>
        <a href="<?php echo BASE_URL; ?>/Product/add" class="btn btn-primary">Thêm sản phẩm ngay</a>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $key => $product): ?>
            <!-- Animation delay based on index for staggered effect -->
            <div class="product-card" style="animation-delay: <?php echo $key * 0.1; ?>s">
                <?php 
                    $imagePath = $product->getImage();
                    if (!empty($imagePath) && file_exists($imagePath)) {
                        $imgSrc = BASE_URL . '/' . $imagePath;
                    } else {
                        $imgSrc = 'https://via.placeholder.com/400x300/1e293b/94a3b8?text=No+Image';
                    }
                ?>
                <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?>" class="product-image">
                
                <div class="product-body">
                    <h2 class="product-title"><?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p class="product-desc"><?php echo nl2br(htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8')); ?></p>
                    
                    <div class="product-footer">
                        <span class="product-price"><?php echo number_format($product->getPrice(), 0, ',', '.'); ?> đ</span>
                        <div style="display: flex; gap: 0.5rem;">
                            <!-- Styled icon-like buttons -->
                            <a href="<?php echo BASE_URL; ?>/Product/edit/<?php echo $product->getID(); ?>" 
                               class="btn btn-sm" 
                               style="background: rgba(255,255,255,0.1); color: #fff;">Sửa</a>
                            
                            <a href="<?php echo BASE_URL; ?>/Product/delete/<?php echo $product->getID(); ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">Xóa</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'app/views/footer.php'; ?>