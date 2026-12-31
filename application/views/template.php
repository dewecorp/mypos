<!DOCTYPE html>
<?php
  $__brand = $this->fungsi->get_setting();
  $shop_name = (isset($__brand->shop_name) && $__brand->shop_name) ? $__brand->shop_name : 'myPOS';
  $shop_logo = isset($__brand->logo) ? $__brand->logo : '';
  $__cls = strtolower($this->router->fetch_class());
  $__met = strtolower($this->router->fetch_method());
  $__ver = file_exists(FCPATH.'version.txt') ? trim(file_get_contents(FCPATH.'version.txt')) : '';
  if (!isset($title) || !$title) {
    $__map = ['dashboard' => 'Dashboard', 'item' => 'Data Barang', 'sale' => 'Transaksi Penjualan', 'setting' => 'Pengaturan Toko', 'user' => 'Pengguna'];
    $__mapmet = ['report' => 'Laporan', 'add' => 'Tambah', 'edit' => 'Ubah', 'print' => 'Cetak'];
    $__nama = isset($__map[$__cls]) ? $__map[$__cls] : ucfirst(str_replace('_', ' ', $__cls));
    if ($__cls == 'sale' && $__met == 'report') { $__nama = 'Laporan Penjualan'; }
    elseif ($__cls == 'sale' && $__met == 'history') { $__nama = 'Riwayat Transaksi'; }
    elseif ($__cls == 'sale' && $__met == 'best_seller') { $__nama = 'Produk Terlaris'; }
    elseif ($__cls == 'item' && $__met == 'stock') { $__nama = 'Stok Barang'; }
    elseif ($__met != 'index' && isset($__mapmet[$__met])) { $__nama .= ' &mdash; '.$__mapmet[$__met]; }
    $__title = $__nama.' | '.$shop_name;
  } else { $__title = $title; }
  $__is_pos = $__cls == 'sale' && $__met == 'index';
?>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?=csrf_meta()?>
  <title><?=$__title?></title>
  <link rel="icon" href="<?=base_url()?>assets/dist/img/sales_icon.svg">
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/toastr/toastr.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap">
  <style>
    :root {
      --brand: #0d9488;
      --brand-2: #10b981;
      --brand-dark: #0f766e;
      --brand-deep: #064e3b;
      --brand-soft: #ccfbf1;
      --ink: #26304a;
      --muted: #7a8397;
      --line: #e7ebf2;
    }
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    body { background: #f3f5fa; color: var(--ink); font-size: 14px; margin: 0; line-height: 1.5; }
    .app { display: flex; flex-direction: column; min-height: 100vh; }

    /* ===== Topbar ===== */
    .topbar {
      position: sticky; top: 0; z-index: 1000;
      background: linear-gradient(90deg, var(--brand), var(--brand-2));
      border-bottom: none;
      display: flex; align-items: center; height: 62px; padding: 0 22px;
      box-shadow: 0 2px 10px rgba(6, 78, 59, .25);
    }
    .topbar .brand { display: flex; align-items: center; gap: .7rem; text-decoration: none; }
    .topbar .brand img, .topbar .brand .brand-avatar {
      width: 40px; height: 40px; border-radius: 11px; object-fit: cover;
    }
    .topbar .brand .brand-avatar {
      background: #fff; color: #047857;
      display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem;
    }
    .topbar .brand .brand-name { font-weight: 800; font-size: 1.15rem; color: #fff; white-space: nowrap; }
    .topbar .clock { color: #d1fae5; font-weight: 600; font-size: 13px; }
    .topbar .user-name { color: #ecfdf5; font-weight: 600; }
    .topbar .dropdown-menu { border-radius: 12px; box-shadow: 0 10px 30px rgba(6,78,59,.18); border: 1px solid #e7ebf2; padding: .4rem 0; }
    .topbar .dropdown-item { border-radius: 8px; margin: 2px 6px; padding: 8px 12px; font-size: 14px; }
    .topbar .dropdown-item i { width: 18px; text-align: center; }
    .dropdown-toggle-no-caret::after { display: none; }
    .topbar .btn-outline-light { color: #fff; border-color: rgba(255,255,255,.55); }
    .topbar .btn-outline-light:hover { background: rgba(255,255,255,.15); color: #fff; border-color: #fff; }
    .sidebar-toggle {
      background: none; border: none; color: #fff; font-size: 1.2rem; cursor: pointer; padding: 6px 10px; border-radius: 8px; margin-right: 14px;
    }
    .sidebar-toggle:hover { background: rgba(255,255,255,.15); }

    /* ===== Layout ===== */
    .layout { display: flex; min-height: 100vh; padding-left: 250px; transition: padding-left .25s ease; }
    .sidebar-collapsed .layout { padding-left: 0; }
    .pos-wrap .layout { padding-left: 0; }
    .main-sidebar {
      width: 250px; flex: 0 0 250px;
      background: linear-gradient(180deg, var(--brand-deep), var(--brand-dark));
      color: #d1fae5;
      transition: margin-left .25s ease; padding: 16px 0;
      position: fixed; top: 62px; left: 0; bottom: 0; z-index: 900;
      overflow-y: auto; overscroll-behavior: contain;
      scroll-behavior: smooth; scrollbar-width: thin;
      scrollbar-color: rgba(255,255,255,.28) transparent;
    }
    .main-sidebar::-webkit-scrollbar { width: 8px; }
    .main-sidebar::-webkit-scrollbar-track { background: transparent; }
    .main-sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.28); border-radius: 999px; }
    .main-sidebar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.45); }
    .sidebar-collapsed .main-sidebar { margin-left: -250px; }
    .main-content { flex: 1; min-width: 0; display: flex; flex-direction: column; }
    .content-wrap { padding: 24px; flex: 1; }
    .main-footer { padding: 14px 24px; border-top: 1px solid #e7ebf2; background: #fff; font-size: 13px; color: #7a8397; text-align: center; }

    /* ===== Sidebar menu ===== */
    .menu-label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,.5); padding: 14px 22px 6px; }
    .menu-item { display: flex; align-items: center; gap: .75rem; padding: 11px 22px; color: #d1fae5; text-decoration: none; font-weight: 500; transition: background .15s; }
    .menu-item i { width: 20px; text-align: center; }
    .menu-item:hover { background: rgba(255,255,255,.09); color: #fff; text-decoration: none; }
    .menu-item.active { background: var(--brand-dark); color: #fff; box-shadow: inset 3px 0 0 #34d399; }

    /* ===== Components (shim lama) ===== */
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 12px rgba(20,35,70,.07); margin-bottom: 1.25rem; }
    .card-header { background: #fff; border-bottom: 1px solid #eef1f6; border-radius: 14px 14px 0 0 !important; padding: 16px 20px; }
    .card-header .card-title { font-weight: 700; color: #26304a; font-size: 1rem; margin: 0; }
    .card-body { padding: 20px; }
    .box { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(20,35,70,.07); margin-bottom: 1.25rem; }
    .box-header { padding: 16px 20px; border-bottom: 1px solid #eef1f6; }
    .box-title { font-weight: 700; color: #26304a; font-size: 1rem; margin: 0; }
    .box-body { padding: 20px; }
    .content-header { margin-bottom: 20px; }
    .content-header h1 { font-weight: 800; color: #26304a; margin: 0; font-size: 1.25rem; }
    .content-header h3 { font-weight: 800; color: #26304a; margin: 0; font-size: 1.05rem; }
    .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 13px; }
    .small-box { border-radius: 14px; color: #fff; padding: 22px; position: relative; overflow: hidden; box-shadow: 0 4px 16px rgba(20,35,70,.14); margin-bottom: 1.25rem; }
    .small-box .inner h3 { font-size: 1.9rem; font-weight: 800; margin: 0 0 4px; }
    .small-box .inner p { margin: 0; opacity: .92; font-weight: 500; }
    .small-box .icon { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-size: 3.4rem; opacity: .35; }
    .bg-info { background: #3b82f6; } .bg-success { background: #22c48b; } .bg-warning { background: #f59e0b; } .bg-danger { background: #ef4444; }
    .bg-teal { background: linear-gradient(135deg, #134e4a, #0f766e); }
    .bg-primary { background: var(--brand-dark); } .bg-secondary { background: #8a94a8; } .bg-gray { background: #6b7280; }
    .text-info { color: #3b82f6; } .text-success { color: #22c48b; } .text-danger { color: #ef4444; } .text-primary { color: var(--brand-dark); }
    .elevation-1 { box-shadow: 0 1px 4px rgba(0,0,0,.12); } .elevation-2 { box-shadow: 0 3px 8px rgba(0,0,0,.16); }
    .elevation-3 { box-shadow: 0 6px 14px rgba(0,0,0,.18); } .elevation-4 { box-shadow: 0 10px 24px rgba(0,0,0,.22); }
    .timeline { position: relative; padding-left: 30px; }
    .timeline::before { content: ''; position: absolute; left: 11px; top: 6px; bottom: 6px; width: 2px; background: #e4e8f0; }
    .timeline > div { position: relative; margin-bottom: 18px; }
    .timeline > div > i { position: absolute; left: -30px; top: 2px; width: 24px; height: 24px; border-radius: 50%; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 11px; }
    .timeline .time-label { margin: 0 0 16px !important; }
    .timeline .time-label span { background: var(--brand-dark); color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .timeline-item { background: #fff; border: 1px solid #eef1f6; border-radius: 12px; padding: 14px 16px; box-shadow: 0 1px 6px rgba(20,35,70,.05); }
    .timeline-header { font-size: 13px; margin: 0 0 6px; }
    .timeline-header a { color: #26304a; font-weight: 700; }
    .timeline-body { font-size: 13px; color: #55607a; }
    .timeline .time { font-size: 12px; color: #9aa3b5; }

    /* ===== Forms & buttons ===== */
    .btn { border-radius: 9px; font-weight: 500; }
    .btn-xs { padding: .15rem .4rem; font-size: .75rem; border-radius: 6px; }
    .btn-primary { background: var(--brand); border-color: var(--brand); }
    .btn-primary:hover, .btn-primary:focus { background: var(--brand-dark); border-color: var(--brand-dark); }
    .btn-info { background: #0891b2; border-color: #0891b2; }
    .btn-info:hover, .btn-info:focus { background: #0e7490; border-color: #0e7490; }
    .form-control { border-radius: 9px; border-color: #dfe3ec; }
    .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(13,148,136,.14); }
    .table td { vertical-align: middle; }
    .table thead th { border-bottom: 2px solid #e4e8f0; color: #4a5368; font-weight: 600; }
    .table-striped tbody tr:nth-of-type(odd) { background: #f8f9fc; }
    .badge { font-weight: 600; }
    .breadcrumb-item a { color: var(--brand); }
    .card > .card-header.bg-warning { background: #f59e0b; }
    .card > .card-header.bg-info { background: #0ea5e9; }
    .card > .card-header.bg-teal { background: linear-gradient(135deg, #134e4a, #0f766e); }
    .card > .card-header.bg-warning .card-title,
    .card > .card-header.bg-info .card-title,
    .card > .card-header.bg-teal .card-title { color: #fff; }

    /* ===== Sale / POS ===== */
    .card-modern { border: none; border-radius: 14px; box-shadow: 0 2px 14px rgba(15,30,65,.08); overflow: hidden; }
    .card-modern .card-header { background: #fff; border-bottom: 1px solid #eef1f6; padding: .9rem 1.25rem; }
    .card-modern .card-header .card-title { font-weight: 700; color: var(--ink); font-size: .95rem; margin: 0; }
    .card-modern .card-body { padding: 1.25rem; }
    .field-label { font-size: 12px; color: #6b7484; font-weight: 600; padding-top: .35rem; }
    .input-modern { border-radius: 9px; border: 1.5px solid #dfe3ec; padding: .5rem .8rem; box-shadow: none !important; }
    .input-modern:focus { border-color: var(--brand); }
    .summarizer { background: linear-gradient(135deg, #134e4a 0%, var(--brand-dark) 100%); border-radius: 14px; color: #fff; padding: 1.15rem 1.25rem; }
    .summarizer .info-label { color: #c7f5ec; font-size: .8rem; }
    .summarizer .info-val { font-weight: 700; font-size: 1.05rem; }
    .btn-rounded { border-radius: 9px; padding: .5rem 1.1rem; font-weight: 600; }
    .cart-table thead th { background: #f5f7fb; color: #4a5368; font-weight: 600; border-bottom: 1px solid #e6eaf1; }
    .total-badge { font-size: 2.2rem; font-weight: 800; line-height: 1; color: #6ee7b7; }
    .pos-side { position: sticky; top: 80px; }
    .pos-actions .btn { margin-bottom: .5rem; }
    .pos-actions .btn:last-child { margin-bottom: 0; }

    /* ===== POS cashier tools ===== */
    .pos-hotkeys { display: flex; gap: .35rem; flex-wrap: wrap; }
    .pos-hotkeys .chip { font-size: 11px; font-weight: 600; color: #55607a; background: #f3f6fa; border: 1px solid #e4e8f0; border-radius: 6px; padding: 3px 7px; white-space: nowrap; }
    kbd { display: inline-block; padding: 1px 5px; font-size: 11px; font-weight: 700; line-height: 1.4; color: #26304a; background: #eef1f6; border: 1px solid #d7dce6; border-bottom-width: 2px; border-radius: 4px; font-family: inherit; }
    .price-result { display: flex; justify-content: space-between; align-items: center; gap: .75rem; padding: .6rem .8rem; border-bottom: 1px solid #eef1f6; cursor: pointer; }
    .price-result:last-child { border-bottom: 0; }
    .price-result:hover, .price-result.active { background: #f0fdfa; }
    .price-result .name { font-weight: 600; color: #26304a; }
    .price-result .meta { font-size: 12px; color: #6b7484; }
    .price-result .price { font-weight: 700; color: var(--brand-dark); white-space: nowrap; }
    .price-detail-box { background: #f0fdfa; border: 1px solid #ccfbf1; border-radius: 12px; padding: 1rem 1.25rem; }
    .price-big { font-size: 1.9rem; font-weight: 800; color: var(--brand-dark); line-height: 1.1; }
    .hold-item { display: flex; justify-content: space-between; align-items: center; gap: .75rem; padding: .65rem .8rem; border: 1px solid #eef1f6; border-radius: 10px; margin-bottom: .5rem; background: #fff; }
    .hold-item:last-child { margin-bottom: 0; }
    .qty-group { display: inline-flex; align-items: center; gap: 2px; }
    .qty-group .btn { padding: .1rem .4rem; font-size: .7rem; line-height: 1.4; }
    .qty-group .qty-val { min-width: 26px; text-align: center; font-weight: 700; font-size: .8rem; }
    .stock-warn { color: #dc2626; font-size: 11px; display: block; }
    .cash-quick .btn { padding: .25rem .5rem; font-size: .75rem; border-radius: 7px; }
    .cash-short { color: #dc2626 !important; }
    .pos-help-table td { padding: .45rem .5rem; font-size: .875rem; }

    /* ===== POS layout ===== */
    .pos-wrap .main-sidebar { display: none; }
    .pos-wrap .content-wrap { padding: 18px 22px; }

    @media (max-width: 992px) {
      .layout { padding-left: 0; }
      .main-sidebar { margin-left: -250px; position: fixed; top: 0; bottom: 0; height: auto; z-index: 1050; -webkit-overflow-scrolling: touch; }
      .sidebar-collapsed .main-sidebar { margin-left: 0; }
      .sidebar-collapsed::before { content: ''; position: fixed; inset: 0; background: rgba(6,24,20,.45); z-index: 1040; }
      .pos-side { position: static; }
    }
    @media (max-width: 576px) {
      .topbar { padding: 0 12px; height: 58px; }
      .topbar .brand-name { max-width: 130px; overflow: hidden; text-overflow: ellipsis; }
      .content-wrap { padding: 16px; }
      .content-header h1, .content-header h3 { font-size: 1.1rem; }
      .small-box { padding: 16px; }
      .small-box .inner h3 { font-size: 1.4rem; }
      .small-box .icon { font-size: 2.4rem; }
    }
  </style>
  <script src="<?=base_url()?>assets/plugins/jquery/jquery.min.js"></script>
  <script src="<?=base_url()?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?=base_url()?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?=base_url()?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?=base_url()?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?=base_url()?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="<?=base_url()?>assets/plugins/sweetalert2/sweetalert2.min.js"></script>
  <script src="<?=base_url()?>assets/plugins/toastr/toastr.min.js"></script>
  <script src="<?=base_url()?>assets/plugins/chart.js/Chart.min.js"></script>
</head>
<body class="<?=$__is_pos ? 'pos-wrap' : ''?>">
<div class="app">
  <!-- Topbar -->
  <div class="topbar">
    <button type="button" class="sidebar-toggle" id="sidebar_toggle" <?=$__is_pos ? 'style="display:none"' : ''?>>
      <i class="fas fa-bars"></i>
    </button>
    <a class="brand" href="<?=site_url($__is_pos ? 'sale' : 'dashboard')?>">
      <?php if(!empty($shop_logo) && file_exists(FCPATH.'uploads/logo/'.$shop_logo)) { ?>
        <img src="<?=base_url('uploads/logo/').$shop_logo?>" alt="<?=htmlspecialchars($shop_name, ENT_QUOTES)?>">
      <?php } else { ?>
        <span class="brand-avatar"><?=strtoupper(substr($shop_name, 0, 1))?></span>
      <?php } ?>
      <span class="brand-name"><?=htmlspecialchars($shop_name, ENT_QUOTES)?></span>
    </a>
    <div class="ml-auto d-flex align-items-center" style="gap:.8rem">
      <span class="clock d-none d-sm-block" id="live_clock"></span>
      <?php
        $__usr = $this->fungsi->user_login();
        $__lv = $__usr ? (int)$__usr->level : 0;
      ?>
      <?php if($__is_pos) { ?>
        <?php if($__lv == 1) { ?>
          <a href="<?=site_url('dashboard')?>" class="btn btn-outline-light btn-sm"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
          <a href="<?=site_url('auth/logout')?>" class="btn btn-outline-light btn-sm" id="logout_link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php } else { ?>
          <a href="<?=site_url('auth/logout')?>" class="btn btn-outline-light btn-sm" id="logout_link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php } ?>
      <?php } else { ?>
        <?php $__uname = ucfirst($__usr ? $__usr->name : ''); ?>
        <?php $__up = ($__usr && !empty($__usr->photo) && file_exists(FCPATH.'uploads/user/'.$__usr->photo)) ? base_url('uploads/user/'.$__usr->photo) : ''; ?>
        <span class="user-name d-none d-sm-inline-block"><?=$__uname?></span>
        <div class="dropdown">
          <button type="button" class="btn p-0 border-0 bg-transparent dropdown-toggle dropdown-toggle-no-caret" data-toggle="dropdown">
            <?php if($__up) { ?>
              <img src="<?=$__up?>" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;border:2px solid rgba(255,255,255,.6);" alt="Foto">
            <?php } else { ?>
              <span class="rounded-circle d-inline-flex align-items-center justify-content-center font-weight-bold" style="width:36px;height:36px;background:#fff;color:#047857;font-size:1rem;"><?=strtoupper(substr($__usr ? $__usr->name : 'U', 0, 1))?></span>
            <?php } ?>
          </button>
          <div class="dropdown-menu dropdown-menu-right">
            <div class="dropdown-item disabled" style="white-space:normal;color:#26304a;">
              <strong><?=$__uname?></strong><br>
              <small class="text-muted"><?=$__lv == 1 ? 'Admin' : 'Kasir'?></small>
            </div>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="<?=site_url('dashboard')?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a class="dropdown-item text-danger" href="<?=site_url('auth/logout')?>" id="logout_link"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>

  <div class="layout" style="flex:1;">
    <?php if(!$__is_pos) { ?>
    <aside class="main-sidebar" id="main_sidebar">
      <div class="menu-label">Menu Utama</div>
      <a href="<?=site_url('dashboard')?>" class="menu-item <?=$__cls == 'dashboard' ? 'active' : ''?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="<?=site_url('item')?>" class="menu-item <?=$__cls == 'item' && $__met != 'stock' ? 'active' : ''?>"><i class="fas fa-archive"></i> Data Barang</a>
      <a href="<?=site_url('item/stock')?>" class="menu-item <?=$__cls == 'item' && $__met == 'stock' ? 'active' : ''?>"><i class="fas fa-boxes"></i> Stok Barang</a>
      <div class="menu-label">Penjualan</div>
      <a href="<?=site_url('sale')?>" class="menu-item <?=$__cls == 'sale' && $__met == 'index' ? 'active' : ''?>"><i class="fas fa-shopping-cart"></i> Kasir</a>
      <a href="<?=site_url('sale/history')?>" class="menu-item <?=$__cls == 'sale' && $__met == 'history' ? 'active' : ''?>"><i class="fas fa-receipt"></i> Riwayat Transaksi</a>
      <a href="<?=site_url('sale/best_seller')?>" class="menu-item <?=$__cls == 'sale' && $__met == 'best_seller' ? 'active' : ''?>"><i class="fas fa-trophy"></i> Produk Terlaris</a>
      <a href="<?=site_url('sale/report')?>" class="menu-item <?=$__cls == 'sale' && $__met == 'report' ? 'active' : ''?>"><i class="fas fa-chart-pie"></i> Laporan Penjualan</a>
      <?php if($__lv == 1) { ?>
      <div class="menu-label">Pengaturan</div>
      <a href="<?=site_url('setting')?>" class="menu-item <?=$__cls == 'setting' ? 'active' : ''?>"><i class="fas fa-cogs"></i> Toko</a>
      <a href="<?=site_url('user')?>" class="menu-item <?=$__cls == 'user' ? 'active' : ''?>"><i class="fas fa-user"></i> Pengguna</a>
      <?php } ?>
      <div class="menu-label">Akun</div>
      <a href="<?=site_url('auth/logout')?>" class="menu-item" id="logout_link"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>
    <?php } ?>

    <div class="main-content">
      <div class="content-wrap">
        <?php echo $contents ?>
      </div>
      <footer class="main-footer">
        <strong>Copyright &copy; <?=date('Y')?> <?=htmlspecialchars($shop_name, ENT_QUOTES)?>.</strong> All rights reserved. <span class="float-right">v<?=$__ver?></span>
      </footer>
    </div>
  </div>
</div>

  <script>
    window.CSRF_NAME = '<?=$this->security->get_csrf_token_name()?>';
    window.CSRF_HASH = '<?=$this->security->get_csrf_hash()?>';
    function csrfData(obj) {
      obj = obj || {};
      if(window.CSRF_NAME) { obj[window.CSRF_NAME] = window.CSRF_HASH; }
      return obj;
    }
    if(window.jQuery) {
      jQuery.ajaxPrefilter(function(options, originalOptions, jqXHR) {
        if((options.type || '').toUpperCase() !== 'POST') { return; }
        if(!window.CSRF_NAME) { return; }
        if(typeof FormData !== 'undefined' && options.data instanceof FormData) {
          if(!options.data.has(window.CSRF_NAME)) { options.data.append(window.CSRF_NAME, window.CSRF_HASH); }
          return;
        }
        var ct = (options.contentType || '').toLowerCase();
        if(ct.indexOf('application/x-www-form-urlencoded') === 0 || !ct) {
          if(typeof options.data === 'string') {
            options.data += '&' + encodeURIComponent(window.CSRF_NAME) + '=' + encodeURIComponent(window.CSRF_HASH);
          } else {
            options.data = options.data || {};
            if(typeof options.data === 'object') {
              options.data[window.CSRF_NAME] = window.CSRF_HASH;
            }
          }
        }
      });
    }
    $(function(){
      $('#sidebar_toggle').on('click', function(){
        $('body').toggleClass('sidebar-collapsed');
      });
      $(document).on('click', function(e){
        if($(window).width() <= 992 && $('body').hasClass('sidebar-collapsed') && !$(e.target).closest('.main-sidebar, #sidebar_toggle').length) {
          $('body').removeClass('sidebar-collapsed');
        }
      });
      $('#tabel').DataTable({
        paging: true, lengthChange: true, searching: true, ordering: true, info: true, autoWidth: true, responsive: true
      });
    });

    $(document).on('click', 'a.swal-delete-link', function(e){
      e.preventDefault();
      var href = $(this).attr('href');
      var title = $(this).data('title') || 'Yakin menghapus data ini?';
      Swal.fire({
        title: title, icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal'
      }).then(function(res){
        if(res && (res.isConfirmed === true || res.value === true)) { window.location.href = href; }
      });
    });

    $(document).on('submit', 'form.swal-delete-form', function(e){
      var $form = $(this);
      if($form.data('confirmed')) { $form.removeData('confirmed'); return true; }
      e.preventDefault();
      var title = $form.data('title') || 'Yakin menghapus data ini?';
      Swal.fire({
        title: title, icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal'
      }).then(function(res){
        if(res.isConfirmed) {
          $form.data('confirmed', true);
          $form[0].submit();
        }
      });
    });

    $(document).on('click', '#logout_link', function(e){
      e.preventDefault();
      var href = $(this).attr('href') || '<?=site_url('auth/logout')?>';
      Swal.fire({
        title: 'Yakin ingin keluar?', text: 'Sesi akun Anda akan berakhir.', icon: 'warning',
        showCancelButton: true, confirmButtonColor: '#dc3545',
        confirmButtonText: 'Ya, keluar', cancelButtonText: 'Tidak'
      }).then(function(result){
        if(result && (result.isConfirmed === true || result.value === true)) { window.location.href = href; }
      });
    });

    function updateClock() {
      var now = new Date();
      var days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
      var months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
      var timeString = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear() +
        ' ' + String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0') + ':' + String(now.getSeconds()).padStart(2,'0');
      var el = document.getElementById('live_clock');
      if(el) { el.textContent = timeString; }
    }
    setInterval(updateClock, 1000);
    updateClock();
  </script>
</body>
</html>
