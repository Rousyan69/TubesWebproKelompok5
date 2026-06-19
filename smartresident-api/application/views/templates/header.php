<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'SmartResident'; ?> — SmartResident</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5;
            min-height: 100vh;
            display: flex;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: #fff;
            padding: 0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.15);
        }

        .sidebar-brand h4 {
            font-weight: 700;
            font-size: 1.3rem;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .sidebar-brand h4 i {
            color: #00d4aa;
            margin-right: 8px;
        }

        .sidebar-user {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-user .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00d4aa, #00b4d8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            color: #1a1a2e;
            flex-shrink: 0;
        }

        .sidebar-user .user-info {
            overflow: hidden;
        }

        .sidebar-user .user-info p {
            margin: 0;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
        }

        .sidebar-user .user-info span {
            font-weight: 600;
            font-size: 0.95rem;
            color: #fff;
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-menu {
            padding: 16px 12px;
        }

        .sidebar-menu .menu-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35);
            padding: 8px 16px;
            margin-top: 8px;
            font-weight: 600;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 4px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.25s ease;
            position: relative;
        }

        .sidebar-menu a i {
            font-size: 1.15rem;
            width: 22px;
            text-align: center;
        }

        .sidebar-menu a:hover {
            background: rgba(0, 212, 170, 0.12);
            color: #00d4aa;
            transform: translateX(4px);
        }

        .sidebar-menu a.active {
            background: linear-gradient(135deg, rgba(0,212,170,0.2), rgba(0,180,216,0.15));
            color: #00d4aa;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,212,170,0.15);
        }

        .sidebar-menu a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: #00d4aa;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-menu a.logout-link {
            color: rgba(255,100,100,0.8);
            margin-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 16px;
        }

        .sidebar-menu a.logout-link:hover {
            background: rgba(255,100,100,0.12);
            color: #ff6464;
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: 260px;
            flex: 1;
            min-height: 100vh;
            padding: 0;
        }

        .topbar {
            background: #fff;
            padding: 18px 32px;
            border-bottom: 1px solid #e8ecf1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .topbar h5 {
            margin: 0;
            font-weight: 700;
            color: #1a1a2e;
            font-size: 1.25rem;
        }

        .topbar .breadcrumb-text {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .content-area {
            padding: 28px 32px;
        }

        /* ========== ALERT STYLES ========== */
        .alert-custom {
            border: none;
            border-radius: 12px;
            padding: 16px 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.35s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .alert-custom.alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
        }

        .alert-custom.alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ========== CARD STYLES ========== */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.04);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        .stat-card .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 16px;
        }

        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-card .stat-label {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 500;
        }

        .stat-total::before { background: linear-gradient(135deg, #667eea, #764ba2); }
        .stat-total .stat-icon { background: rgba(102,126,234,0.12); color: #667eea; }
        .stat-total .stat-number { color: #667eea; }

        .stat-menunggu::before { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stat-menunggu .stat-icon { background: rgba(245,158,11,0.12); color: #f59e0b; }
        .stat-menunggu .stat-number { color: #f59e0b; }

        .stat-diproses::before { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .stat-diproses .stat-icon { background: rgba(59,130,246,0.12); color: #3b82f6; }
        .stat-diproses .stat-number { color: #3b82f6; }

        .stat-selesai::before { background: linear-gradient(135deg, #10b981, #059669); }
        .stat-selesai .stat-icon { background: rgba(16,185,129,0.12); color: #10b981; }
        .stat-selesai .stat-number { color: #10b981; }

        /* ========== TABLE STYLES ========== */
        .table-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .table-card .card-header-custom {
            padding: 20px 24px;
            background: #fff;
            border-bottom: 1px solid #e8ecf1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-card .card-header-custom h5 {
            margin: 0;
            font-weight: 700;
            color: #1a1a2e;
        }

        .table-custom {
            margin: 0;
        }

        .table-custom thead {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
        }

        .table-custom thead th {
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 14px 16px;
            border: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-custom tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 0.9rem;
            border-bottom: 1px solid #f0f2f5;
        }

        .table-custom tbody tr:hover {
            background-color: #f8fafc;
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        /* ========== BADGE STATUS ========== */
        .badge-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .badge-menunggu {
            background: rgba(245,158,11,0.12);
            color: #d97706;
        }

        .badge-diproses {
            background: rgba(59,130,246,0.12);
            color: #2563eb;
        }

        .badge-selesai {
            background: rgba(16,185,129,0.12);
            color: #059669;
        }

        /* ========== FORM STYLES ========== */
        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.04);
        }

        .form-card .form-label {
            font-weight: 600;
            color: #1a1a2e;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .form-card .form-control,
        .form-card .form-select {
            border: 2px solid #e8ecf1;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.9rem;
            transition: all 0.25s ease;
        }

        .form-card .form-control:focus,
        .form-card .form-select:focus {
            border-color: #00d4aa;
            box-shadow: 0 0 0 3px rgba(0,212,170,0.15);
        }

        /* ========== BUTTONS ========== */
        .btn-simpan {
            background: linear-gradient(135deg, #00d4aa, #00b4d8);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 12px 32px;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,212,170,0.3);
        }

        .btn-simpan:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,212,170,0.4);
            color: #fff;
        }

        .btn-edit {
            background: rgba(245,158,11,0.12);
            color: #d97706;
            border: none;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-edit:hover {
            background: #f59e0b;
            color: #fff;
        }

        .btn-hapus {
            background: rgba(239,68,68,0.12);
            color: #dc2626;
            border: none;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-hapus:hover {
            background: #ef4444;
            color: #fff;
        }

        /* ========== IMAGE PREVIEW ========== */
        .img-thumbnail-custom {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }

        .img-thumbnail-custom:hover {
            transform: scale(1.8);
            z-index: 10;
            position: relative;
        }

        /* ========== CHART CARD ========== */
        .chart-card {
            background: #fff;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.04);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<!-- ========== SIDEBAR ========== -->
<div class="sidebar">
    <div class="sidebar-brand">
        <h4><i class="bi bi-building"></i> SmartResident</h4>
    </div>

    <div class="sidebar-user">
        <div class="avatar">
            <?php echo strtoupper(substr($user_nama, 0, 1)); ?>
        </div>
        <div class="user-info">
            <span><?php echo htmlspecialchars($user_nama); ?></span>
            <p>Administrator</p>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Menu Utama</div>
        <a href="<?php echo base_url('dashboard'); ?>" class="<?php echo ($active_menu == 'dashboard') ? 'active' : ''; ?>">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="<?php echo base_url('laporan'); ?>" class="<?php echo ($active_menu == 'laporan') ? 'active' : ''; ?>">
            <i class="bi bi-file-earmark-text-fill"></i> Manajemen Laporan
        </a>
        <a href="<?php echo base_url('statistik'); ?>" class="<?php echo ($active_menu == 'statistik') ? 'active' : ''; ?>">
            <i class="bi bi-bar-chart-fill"></i> Statistik Grafik
        </a>

        <a href="<?php echo base_url('auth/logout'); ?>" class="logout-link">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </div>
</div>

<!-- ========== MAIN CONTENT ========== -->
<div class="main-content">
    <div class="topbar">
        <div>
            <h5><?php echo $title; ?></h5>
            <span class="breadcrumb-text">SmartResident / <?php echo $title; ?></span>
        </div>
    </div>

    <div class="content-area">
        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-custom alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-custom alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?php echo $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
