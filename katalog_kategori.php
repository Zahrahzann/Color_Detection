<?php
if (!isset($categories)) die('Controller tidak menyediakan data kategori.');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Kategori</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/system_ordering/public/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="/system_ordering/public/assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            margin: 0;
        }

        .container-fluid {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
            gap: 20px;
            padding: 30px 0;
        }

        .page-header-left h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a202c;
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 0 0 8px 0;
            letter-spacing: -0.5px;
        }

        .page-header-left h1 i {
            color: #4f46e5;
            font-size: 32px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-subtitle {
            font-size: 16px;
            color: #64748b;
            margin-left: 47px;
            font-weight: 400;
        }

        /* Add Button */
        .btn-add {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
        }

        .btn-add:hover {
            background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
        }

        /* Add Form Card */
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            font-size: 15px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 10px;
            display: block;
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
            background: white;
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-right: 10px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .btn-secondary {
            background: #6b7280;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 14px rgba(107, 114, 128, 0.3);
        }

        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);
        }

        /* Categories Container */
        .categories-container {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding: 25px 0;
            scroll-behavior: smooth;
        }

        .categories-container::-webkit-scrollbar {
            height: 10px;
        }

        .categories-container::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .categories-container::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 10px;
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
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
        }

        .category-card:hover {
            min-width: 450px;
            width: 450px;
            box-shadow: 0 12px 48px rgba(0, 0, 0, 0.15);
            z-index: 10;
            border-color: rgba(79, 70, 229, 0.3);
            transform: translateY(-5px);
        }

        /* Category Background */
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(248, 250, 252, 0.1) 100%);
            transition: all 0.4s;
        }

        .category-card:nth-child(even)::before {
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.1) 0%, rgba(241, 245, 249, 0.1) 100%);
        }

        .category-card:hover::before {
            background: linear-gradient(135deg, rgba(250, 251, 252, 0.2) 0%, rgba(240, 242, 245, 0.2) 100%);
        }

        /* Pattern Overlay */
        .category-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle, rgba(79, 70, 229, 0.03) 1px, transparent 1px);
            background-size: 25px 25px;
        }

        /* Category Content */
        .category-content {
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 30px;
            color: #1a202c;
            z-index: 1;
        }

        /* Icon Area */
        .category-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.2);
            margin-bottom: auto;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .category-card:hover .category-icon {
            transform: scale(1.1) translateY(-5px);
            box-shadow: 0 12px 35px rgba(79, 70, 229, 0.3);
        }

        .category-icon i {
            font-size: 42px;
            color: white;
        }

        /* Category Info */
        .category-info {
            transition: all 0.4s;
        }

        .category-name {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #1a202c;
            background: linear-gradient(135deg, #1a202c 0%, #374151 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .category-desc {
            font-size: 14px;
            opacity: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            line-height: 1.6;
            margin-bottom: 18px;
            color: #64748b;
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
            background: rgba(79, 70, 229, 0.1);
            backdrop-filter: blur(15px);
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            color: #4f46e5;
            border: 1px solid rgba(79, 70, 229, 0.2);
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.1);
        }

        /* Category Actions */
        .category-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            opacity: 0;
            transform: translateY(25px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .category-card:hover .category-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .btn-sm {
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-info {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: white;
        }

        .btn-info:hover {
            background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
            color: white;
            text-decoration: none;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 100px 30px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .empty-state i {
            font-size: 90px;
            color: #cbd5e1;
            margin-bottom: 25px;
        }

        .empty-state h4 {
            font-size: 24px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 12px;
        }

        .empty-state p {
            color: #94a3b8;
            font-size: 16px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .categories-container {
                flex-direction: column;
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
                opacity: 0.95;
                max-height: 100px;
            }

            .category-actions {
                opacity: 1;
                transform: translateY(0);
            }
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
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="/admin/consumable/katalog_kategori/delete?id=<?= $cat['id'] ?>"
                                                    class="btn-sm btn-danger"
                                                    onclick="return confirm('Yakin hapus kategori ini?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                                <a href="/admin/consumable/katalog_produk?category=<?= urlencode($cat['name']) ?>"
                                                    class="btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> Lihat Produk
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