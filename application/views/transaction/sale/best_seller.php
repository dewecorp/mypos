<?php
  $top = array_slice($rows, 0, 10);
  $labels = [];
  $values = [];
  foreach($top as $t) {
    $labels[] = $t->name;
    $values[] = (int)$t->qty_sold;
  }
?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2 align-items-center">
      <div class="col-sm-6">
        <h1>Produk Terlaris</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right mb-0">
          <li class="breadcrumb-item"><a href="<?=site_url('dashboard')?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Produk Terlaris</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
  <div class="row">
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#ccfbf1;color:#0f766e;font-size:1.2rem;"><i class="fas fa-boxes"></i></span>
          <div>
            <div class="text-muted small">Item Terjual</div>
            <div class="font-weight-bold" style="font-size:1.3rem;"><?=number_format($qty_total, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#d1fae5;color:#047857;font-size:1.2rem;"><i class="fas fa-coins"></i></span>
          <div>
            <div class="text-muted small">Omzet Produk</div>
            <div class="font-weight-bold" style="font-size:1.3rem;">Rp <?=number_format($revenue_total, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#ecfeff;color:#0e7490;font-size:1.2rem;"><i class="fas fa-receipt"></i></span>
          <div>
            <div class="text-muted small">Transaksi</div>
            <div class="font-weight-bold" style="font-size:1.3rem;"><?=number_format($trx_total, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#fef3c7;color:#b45309;font-size:1.2rem;"><i class="fas fa-barcode"></i></span>
          <div>
            <div class="text-muted small">Produk Berbeda</div>
            <div class="font-weight-bold" style="font-size:1.3rem;"><?=number_format(count($rows), 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="get" action="<?=site_url('sale/best_seller')?>">
        <div class="row">
          <div class="col-md-3">
            <label class="small text-muted mb-1">Dari Tanggal</label>
            <input type="date" name="start" value="<?=htmlspecialchars($start)?>" class="form-control form-control-sm">
          </div>
          <div class="col-md-3">
            <label class="small text-muted mb-1">Sampai Tanggal</label>
            <input type="date" name="end" value="<?=htmlspecialchars($end)?>" class="form-control form-control-sm">
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Terapkan</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <?php if(count($rows) > 0) { ?>
  <div class="card">
    <div class="card-header bg-teal">
      <h3 class="card-title mb-0"><i class="fas fa-chart-bar mr-1"></i> 10 Produk Teratas (Qty)</h3>
    </div>
    <div class="card-body">
      <canvas id="top_chart" height="110"></canvas>
    </div>
  </div>
  <?php } ?>

  <div class="card">
    <div class="card-header bg-teal">
      <h3 class="card-title mb-0"><i class="fas fa-trophy mr-1"></i> Peringkat Produk</h3>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0" id="best_table">
          <thead>
            <tr>
              <th class="text-center" style="width:60px">#</th>
              <th>Barcode</th>
              <th>Nama Barang</th>
              <th class="text-right">Harga</th>
              <th class="text-center">Qty Terjual</th>
              <th class="text-right">Omzet</th>
              <th class="text-center">Stok Sisa</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $rank = 1; foreach($rows as $r) {
              $stock = (int)$r->stock;
              if($stock <= 0) { $badge = '<span class="badge badge-danger">Habis</span>'; }
              elseif($stock < 5) { $badge = '<span class="badge badge-warning">Menipis</span>'; }
              else { $badge = '<span class="badge badge-success">Aman</span>'; }
              $rankClass = $rank <= 3 ? 'badge-primary' : 'badge-secondary';
            ?>
            <tr>
              <td class="text-center"><span class="badge <?=$rankClass?>"><?=$rank++?></span></td>
              <td><?=htmlspecialchars($r->barcode)?></td>
              <td class="font-weight-bold"><?=htmlspecialchars($r->name)?></td>
              <td class="text-right">Rp <?=number_format((int)$r->price, 0, ',', '.')?></td>
              <td class="text-center font-weight-bold"><?=number_format((int)$r->qty_sold, 0, ',', '.')?></td>
              <td class="text-right">Rp <?=number_format((int)$r->revenue, 0, ',', '.')?></td>
              <td class="text-center"><?=$stock?> <?=$badge?></td>
              <td class="text-center text-nowrap">
                <?php if((int)$this->fungsi->user_login()->level === 1) { ?>
                <a href="<?=site_url('item/edit/'.$r->item_id)?>" class="btn btn-primary btn-sm" title="Edit barang"><i class="fa fa-edit"></i></a>
                <?php } ?>
                <a href="<?=site_url('item/barcode_qrcode/'.$r->item_id)?>" class="btn btn-secondary btn-sm" title="Barcode"><i class="fa fa-barcode"></i></a>
              </td>
            </tr>
            <?php } ?>
            <?php if(count($rows) === 0) { ?>
            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada penjualan pada periode ini.</td></tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<?php if(count($rows) > 0) { ?>
<script>
  $(function () {
    var ctx = document.getElementById('top_chart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?=json_encode($labels)?>,
        datasets: [{
          label: 'Qty terjual',
          data: <?=json_encode($values)?>,
          backgroundColor: '#0d9488',
          hoverBackgroundColor: '#0f766e',
          borderRadius: 6,
          maxBarThickness: 46
        }]
      },
      options: {
        legend: { display: false },
        scales: {
          yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }],
          xAxes: [{ gridLines: { display: false } }]
        }
      }
    });
    $('#best_table').DataTable({
      paging: true,
      searching: true,
      ordering: true,
      info: true,
      autoWidth: false,
      responsive: true,
      order: [[4, 'desc']]
    });
  });
</script>
<?php } ?>
