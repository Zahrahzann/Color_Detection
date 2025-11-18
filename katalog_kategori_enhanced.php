<?php
if (!isset($categories)) die('Controller tidak menyediakan data kategori.');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Kategori</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/system_ordering/public/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="/system_ordering/public/assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        #content-wrapper {
            position: relative;
            z-index: 1;
        }

        .container-fluid {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            flex-wrap: wrap;
            gap: 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 30px 35px;
            border-radius: 20px;
            box-shadow: 
                0 10px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-header-left h1 {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 0 0 8px 0;
            letter-spacing: -0.5px;
        }

        .page-header-left h1 i {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 32px;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        .page-subtitle {
            font-size: 14px;
            color: #6c757d;
            margin-left: 47px;
            font-weight: 400;
        }

        /* Add Button */
        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            color: white;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.35);
            position: relative;
            overflow: hidden;
        }

        .btn-add::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-add:hover::before {
            left: 100%;
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
        }

        .btn-add:active {
            transform: translateY(-1px);
        }

        /* Add Form Card */
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: none;
            box-shadow: 
                0 10px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            padding: 35px;
            margin-bottom: 30px;
            animation: slideDown 0.6s ease-out;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 10px;
            display: block;
            letter-spacing: 0.3px;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 14px;
            transition: all 0.3s;
            width: 100%;
            background: white;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
            background: white;
        }

        .btn-success {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            color: white;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 6px 20px rgba(0, 184, 148, 0.3);
            cursor: pointer;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 184, 148, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            color: white;
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.3);
        }

        /* Categories Container */
        .categories-container {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding: 25px 5px;
            scroll-behavior: smooth;
        }

        .categories-container::-webkit-scrollbar {
            height: 10px;
        }

        .categories-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        .categories-container::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            transition: background 0.3s;
        }

        .categories-container::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.7);
        }

        /* Category Card */
        .category-card {
            position: relative;
            min-width: 240px;
            width: 240px;
            height: 380px;
            border-radius: 24px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 10px 40px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            animation: fadeInUp 0.6s ease-out backwards;
        }

        .category-card:nth-child(1) { animation-delay: 0.1s; }
        .category-card:nth-child(2) { animation-delay: 0.2s; }
        .category-card:nth-child(3) { animation-delay: 0.3s; }
        .category-card:nth-child(4) { animation-delay: 0.4s; }
        .category-card:nth-child(5) { animation-delay: 0.5s; }
        .category-card:nth-child(6) { animation-delay: 0.6s; }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .category-card:hover {
            min-width: 450px;
            width: 450px;
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.25),
                0 0 0 1px rgba(255, 255, 255, 0.8) inset;
            z-index: 10;
        }

        /* Category Background */
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            transition: all 0.5s;
        }

        .category-card:nth-child(6n+1)::before {
            background: linear-gradient(135deg, #fff5f5 0%, #ffe5e5 100%);
        }

        .category-card:nth-child(6n+2)::before {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        }

        .category-card:nth-child(6n+3)::before {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        }

        .category-card:nth-child(6n+4)::before {
            background: linear-gradient(135deg, #fefce8 0%, #fef9c3 100%);
        }

        .category-card:nth-child(6n+5)::before {
            background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
        }

        .category-card:nth-child(6n+6)::before {
            background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
        }

        .category-card:hover::before {
            transform: scale(1.05);
        }

        /* Pattern Overlay */
        .category-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(102, 126, 234, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(118, 75, 162, 0.03) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.5s;
        }

        .category-card:hover::after {
            opacity: 1;
        }

        /* Category Content */
        .category-content {
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 30px;
            color: #2c3e50;
            z-index: 1;
        }

        /* Icon Area */
        .category-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 22px;
            box-shadow: 
                0 10px 30px rgba(102, 126, 234, 0.3),
                0 0 0 4px rgba(255, 255, 255, 0.5);
            margin-bottom: auto;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .category-icon::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: rotate(45deg);
            transition: all 0.5s;
        }

        .category-card:hover .category-icon {
            transform: scale(1.1) translateY(-5px) rotate(5deg);
            box-shadow: 
                0 15px 40px rgba(102, 126, 234, 0.4),
                0 0 0 6px rgba(255, 255, 255, 0.7);
        }

        .category-card:hover .category-icon::before {
            left: 150%;
        }

        .category-icon i {
            font-size: 42px;
            color: white;
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        /* Category Info */
        .category-info {
            transition: all 0.5s;
        }

        .category-name {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.3;
        }

        .category-desc {
            font-size: 13px;
            opacity: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.5s;
            line-height: 1.8;
            margin-bottom: 18px;
            color: #5a6c7d;
            font-weight: 400;
        }

        .category-card:hover .category-desc {
            opacity: 1;
            max-height: 120px;
        }

        /* Item Count Badge */
        .item-count {
            position: absolute;
            top: 25px;
            right: 25px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
            color: #667eea;
            border: 2px solid rgba(102, 126, 234, 0.2);
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .category-card:hover .item-count {
            transform: scale(1.05);
            border-color: rgba(102, 126, 234, 0.4);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Category Actions */
        .category-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s;
        }

        .category-card:hover .category-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .btn-sm {
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 12px;
            border: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .btn-sm::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.4s, height 0.4s;
        }

        .btn-sm:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-sm i,
        .btn-sm span {
            position: relative;
            z-index: 1;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f7b731 0%, #f7931e 100%);
            color: white;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(247, 183, 49, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-danger {
            background: linear-gradient(135deg, #f5576c 0%, #e74c3c 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 87, 108, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-info {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
            color: white;
        }

        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(54, 185, 204, 0.4);
            color: white;
            text-decoration: none;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 100px 40px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 
                0 10px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            animation: fadeInUp 0.6s ease-out;
        }

        .empty-state i {
            font-size: 100px;
            background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 25px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .empty-state h4 {
            font-size: 24px;
            font-weight: 700;
            color: #495057;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .empty-state p {
            color: #6c757d;
            font-size: 15px;
            font-weight: 400;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container-fluid {
                padding: 20px;
            }

            .page-header {
                padding: 25px;
            }

            .page-header-left h1 {
                font-size: 24px;
            }

            .page-subtitle {
                margin-left: 39px;
            }

            .categories-container {
                flex-direction: column;
                padding: 20px 0;
            }

            .category-card {
                width: 100%;
                min-width: 100%;
            }

            .category-card:hover {
                width: 100%;
                min-width: 100%;
            }

            .category-desc {
                opacity: 1;
                max-height: 120px;
            }

            .category-actions {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Smooth Transitions */
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include __DIR__ . '/../../layout/sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include __DIR__ . '/../../layout/topbar.php'; ?>
                <div class="container-fluid">

                    <div class="page-header">
                        <div class="page-header-left">
                            <h1>
                                <i class="fas fa-shopping-bag"></i>
                                Kategori Katalog Consumable
                            </h1>
                            <p class="page-subtitle">Kelola kategori untuk produk consumable</p>
                        </div>
                        <button class="btn-add" onclick="document.getElementById('addForm').style.display='block'">
                            <i class="fas fa-plus"></i> Tambah Kategori
                        </button>
                    </div>

                    <!-- Form Tambah Category -->
                    <div id="addForm" style="display:none;" class="form-card">
                        <form action="/admin/consumable/katalog_kategori/add" method="POST">
                            <div class="form-group">
                                <label for="name">Nama Kategori</label>
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Masukkan nama kategori">
                            </div>
                            <button type="submit" class="btn-success">
                                <i class="fas fa-check"></i> Simpan
                            </button>
                            <button type="button" class="btn-secondary" onclick="document.getElementById('addForm').style.display='none'">
                                Batal
                            </button>
                        </form>
                    </div>

                    <?php if (empty($categories)): ?>
                        <div class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <h4>Belum Ada Kategori</h4>
                            <p>Tidak ada kategori produk yang tersedia saat ini.</p>
                        </div>
                    <?php else: ?>
                        <div class="categories-container">
                            <?php
                            $icons = ['box-open', 'tools', 'hard-hat', 'cogs', 'screwdriver', 'wrench'];
                            $index = 0;
                            foreach ($categories as $cat):
                                $icon = $icons[$index % count($icons)];
                                $index++;
                            ?>
                                <div class="category-card">
                                    <div class="category-content">
                                        <div class="item-count">
                                            <i class="fas fa-cube"></i>
                                            <span><?= $cat['item_count'] ?? '0' ?> items</span>
                                        </div>

                                        <div class="category-icon">
                                            <i class="fas fa-<?= $icon ?>"></i>
                                        </div>

                                        <div class="category-info">
                                            <div class="category-name"><?= strtoupper(htmlspecialchars($cat['name'])) ?></div>
                                            <div class="category-desc">
                                                Klik untuk melihat semua produk dalam kategori <?= htmlspecialchars($cat['name']) ?>.
                                            </div>

                                            <div class="category-actions">
                                                <a href="/admin/consumable/katalog_kategori/edit?id=<?= $cat['id'] ?>" class="btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> <span>Edit</span>
                                                </a>
                                                <a href="/admin/consumable/katalog_kategori/delete?id=<?= $cat['id'] ?>"
                                                    class="btn-sm btn-danger"
                                                    onclick="return confirm('Yakin hapus kategori ini?')">
                                                    <i class="fas fa-trash"></i> <span>Hapus</span>
                                                </a>
                                                <a href="/admin/consumable/katalog_produk?category=<?= urlencode($cat['name']) ?>"
                                                    class="btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> <span>Lihat Produk</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php include __DIR__ . '/../../layout/footer.php'; ?>
        </div>
    </div>

    <script src="/system_ordering/public/assets/vendor/jquery/jquery.min.js"></script>
    <script src="/system_ordering/public/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/system_ordering/public/assets/js/sb-admin-2.min.js"></script>
</body>

</html>
