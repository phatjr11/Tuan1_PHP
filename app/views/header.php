<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Junior Sốp'; ?></title>
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    <!-- Main CSS with Timestamp for Cache Busting -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="<?php echo BASE_URL; ?>/" class="logo">Junior <span style="color: #fff;">Sốp</span></a>
                <div class="nav-links">
                    <a href="<?php echo BASE_URL; ?>/Product/list">Sản phẩm</a>
                    <a href="<?php echo BASE_URL; ?>/Product/add" class="btn btn-primary" style="margin-left: 1.5rem;">+ Thêm mới</a>
                </div>
            </nav>
        </div>
    </header>
    <main class="container">
